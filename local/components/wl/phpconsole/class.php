<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Application;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\Response\Component;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;

global $APPLICATION, $USER;

class PhpconsoleComponent extends CBitrixComponent implements Controllerable, Errorable
{
    private const COMPONENT_NAME = 'wl:phpconsole';
    private static string $dataPath;
    protected ErrorCollection $errorCollection;
    private bool $hasAccess;

    public function __construct($component = null)
    {
        global $USER;
        $this->hasAccess = $USER->isAdmin();

        $this->errorCollection = new ErrorCollection();

        self::$dataPath = __DIR__ . "/files";

        //$class_path = substr(__DIR__, strlen($_SERVER["DOCUMENT_ROOT"]));
        //$class_path = $this->GetPath();

        parent::__construct($component);
    }

    public function configureActions(): array
    {
        return [
            'loadIndex' => ['prefilters' => [new Csrf()]],
            'loadFile' => ['prefilters' => [new Csrf()]],
            'saveFile' => ['prefilters' => [new Csrf()]],
            'loadMeta' => ['prefilters' => [new Csrf()]],
            'saveMeta' => ['prefilters' => [new Csrf()]],
            'unlink' => ['prefilters' => [new Csrf()]],
        ];
    }

    public function onPrepareComponentParams($arParams): array
    {
        return $arParams;
    }

    /**
     * Load index action
     * @return Component
     * @throws Exception
     */
    public function loadIndexAction(): Component
    {
        $this->checkAccess();

        return new Component(
            self::COMPONENT_NAME,
            '',
            [
                'PAGE' => 'index',
            ]
        );
    }

    /**
     * Check access
     * @return void
     * @throws Exception
     */
    private function checkAccess(): void
    {
        if (!$this->hasAccess) {
            throw new Exception(Loc::getMessage('ACCESS_DENIED'), 1);
        }
    }

    /**
     * Load metadata action
     * @return string
     * @throws Exception
     * @global $_REQUEST =
     * [
     *   'FILE_ID' => file ID
     * ]
     */
    public function loadMetaAction(): string
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        if (!isset($request['FILE_ID'])) {
            throw new Exception(Loc::getMessage('REQUIRED_REQUEST_ARGUMENTS_MISSING'), 4);
        }

        $index = self::getIndex();
        if ($res = $index[$request['FILE_ID']]) {
            return Json::encode($res);
        }
        throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 3);
    }

    /**
     * Get index (load file contents)
     * @return array
     */
    private static function getIndex(): array
    {
        if (!self::checkIndex($indexFile)) {
            return [];
        }
        $content = file_get_contents($indexFile);
        return $content ? Json::decode($content) : [];
    }

    /**
     * Check index for existence
     * @param string &$indexFile - return file path
     * @return bool
     */
    private static function checkIndex(&$indexFile = ''): bool
    {
        $indexFile = self::$dataPath . '/index.json';
        return file_exists($indexFile);
    }

    /**
     * Save metadata action
     * @return void
     * @throws Exception
     * @global $_REQUEST =
     * [
     *   'FILE_ID' => file ID,
     *   'TITLE' => file title,
     *   'DESCRIPTION' => file description
     * ]
     */
    public function saveMetaAction(): void
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        if (!isset($request['FILE_ID']) || !(isset($request['TITLE']) || isset($request['DESCRIPTION']))) {
            throw new Exception(Loc::getMessage('REQUIRED_REQUEST_ARGUMENTS_MISSING'), 4);
        }

        $index = self::getIndex();
        if ($index[$request['FILE_ID']]) {
            if (isset($request['TITLE']) && ($title = trim($request['TITLE']))) {
                $index[$request['FILE_ID']]['TITLE'] = $title;
            }
            if (isset($request['DESCRIPTION']) && ($description = trim($request['DESCRIPTION']))) {
                $index[$request['FILE_ID']]['DESCRIPTION'] = $description;
            }
            self::setIndex($index);
            return;
        }
        throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 3);
    }

    /**
     * Unlink file action
     * @return void
     * @throws Exception
     * @global $_REQUEST =
     * [
     *   'FILE_ID' => file ID,
     * ]
     */
    public function unlinkAction(): void
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        if (!isset($request['FILE_ID'])) {
            throw new Exception(Loc::getMessage('REQUIRED_REQUEST_ARGUMENTS_MISSING'), 4);
        }

        $index = self::getIndex();
        if ($index[$request['FILE_ID']]) {
            unset($index[$request['FILE_ID']]);
            self::setIndex($index);
            if (self::checkFileById($request['FILE_ID'], $fileName)) {
                unlink($fileName);
            }
            return;
        }

        throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 3);
    }

    /**
     * Create file ID
     * @return string
     */
    private static function createFileId(): string
    {
        return uniqid('php_');
    }

    /**
     * Set index (save file)
     * @param array $data
     * @return void
     */
    private static function setIndex(array $data): void
    {
        self::checkIndex($indexFile);
        file_put_contents($indexFile, Json::encode($data));
    }

    /**
     * Load file action
     * @return string
     * @throws Exception
     * @global $_REQUEST =
     * [
     *   'FILE_ID' => file ID
     * ]
     */
    public function loadFileAction(): string
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        if (!isset($request['FILE_ID'])) {
            throw new Exception(Loc::getMessage('REQUIRED_REQUEST_ARGUMENTS_MISSING'), 4);
        }

        $file = self::getFileDataById($request['FILE_ID']);
        if ($file !== false) {
            return $file['CONTENT'];
        }
        throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 3);
    }

    /**
     * Get file with metadata by ID
     * @param $fileId
     * @return array|false
     * @throws Exception
     */
    private static function getFileDataById($fileId): array|false
    {
        $index = self::getIndex();
        if ($res = $index[$fileId]) {
            $contents = self::getFileById($fileId);
            if ($contents === false) {
                throw new Exception(Loc::getMessage('FILE_CONTENTS_NOT_FOUND'), 2);
            }

            $file = [];
            if (!empty($res['TITLE'])) {
                $file[] = "//title: " . $res['TITLE'];
            }
            $file[] = "//fileId: " . $fileId;
            $file[] = $contents;

            $res['CONTENT'] = implode("\n", $file);
            return $res;
        }
        return false;
    }

    /**
     * Get file content by ID
     * @param string $fileId - file ID
     * @return string
     */
    private static function getFileById(string $fileId): string|false
    {
        if (!self::checkFileById($fileId, $fileName)) {
            return '';
        }
        return file_get_contents($fileName);
    }

    /**
     * Check file ID for existence
     * @param string $fileId - file ID
     * @param string|null &$fileName - file path
     * @return bool
     */
    private static function checkFileById(string $fileId, string|null &$fileName = ''): bool
    {
        $fileName = self::$dataPath . '/' . $fileId . '.txt';
        return file_exists($fileName);
    }

    /**
     * Save file
     * @return string
     * @throws Exception
     * @global $_REQUEST =
     * [
     *   'FILE_DATA' => file data
     * ]
     */
    public function saveFileAction(): string
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        if (!isset($request['FILE_DATA'])) {
            throw new Exception(Loc::getMessage('REQUIRED_REQUEST_ARGUMENTS_MISSING'), 4);
        }

        $arContentVars = self::getContentVars($request['FILE_DATA']);
        $title = $arContentVars['TITLE'] ?: Loc::getMessage('NEW_FILE_TITLE');
        $fileId = $arContentVars['FILE_ID'];

        $index = self::getIndex();
        if ($fileId && !isset($index[$fileId])) {
            throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 5);
        }
        if ($fileId && isset($index[$fileId])) {
            $index[$fileId]['TITLE'] = $title;
        } else {
            $fileId = self::createFileId();
            $index[$fileId] = [
                'TITLE' => $title,
                'DESCRIPTION' => '',
            ];
        }
        self::setIndex($index);

        self::checkFileById($fileId, $fileName);
        file_put_contents($fileName, $arContentVars['CONTENT']);

        $file = self::getFileDataById($fileId);
        return $file['CONTENT'];
    }

    private static function getContentVars($content): array
    {
        $title = '';
        $fileId = '';
        $arContent = explode("\n", $content);
        $strTitle = current($arContent);
        if (preg_match('~^\s*//title:\s*(.*)\s*$~', $strTitle, $matches)) {
            $hasTitle = true;
            $title = trim($matches[1]);
            array_shift($arContent);
        }
        $strFileId = current($arContent);
        if (preg_match('~^\s*//fileId:\s*(.*)\s*$~', $strFileId, $matches)) {
            $hasFileId = true;
            $fileId = trim($matches[1]);
            array_shift($arContent);
        }
        return [
            'TITLE' => $title,
            'FILE_ID' => $fileId,
            'CONTENT' => implode("\n", $arContent),
        ];
    }

    /**
     * Delete log files
     * @return bool
     * @throws Exception
     * @global $_REQUEST = [
     *   'PATH' => log folder for LogManager logger
     *   'FILE_IDS' => [] log file IDs for LogManager logger
     * ]
     */
    public function deleteLogAction(): bool
    {
        if (!$this->hasAccess) {
            return false;
        }

        $request = Application::getInstance()->getContext()->getRequest();

        if (!LogManager::checkFolder($request['PATH'])) {
            throw new Exception("Log folder does not exist", 1);
        }
        LogManager::deleteLogById($request['PATH'], $request['FILE_IDS']);
        return true;
    }

    /**
     * Component run
     * @return void
     * @throws \Bitrix\Main\ArgumentException
     */
    public function executeComponent(): void
    {
        if (!$this->hasAccess) {
            return;
        }
        switch ($this->arParams['PAGE']) {
            case 'log':
                /*$this->arResult['LOG'] = LogManager::loadLogFile(
                    $this->arParams['PATH'],
                    $this->arParams['FILE_ID'],
                    true
                );*/
                break;
            case 'index':
                $this->arResult['INDEX'] = self::getIndex();
                uasort($this->arResult['INDEX'], fn($a, $b) => $a['TITLE'] <=> $b['TITLE']);
                break;
            default:
                break;
        }
        $this->includeComponentTemplate($this->arParams['PAGE'] ?? '');
    }

    /**
     * Returns error array
     * @return Error[]
     */
    public function getErrors(): array
    {
        return $this->errorCollection->toArray();
    }

    /**
     * Returns error by code
     * @param mixed $code - error code (string|int)
     * @return Error
     */
    public function getErrorByCode($code): Error
    {
        return $this->errorCollection->getErrorByCode($code);
    }
}
