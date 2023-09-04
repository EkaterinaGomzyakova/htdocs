<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Application;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Engine\Response\Component;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Web\Json;

global $APPLICATION, $USER;

class PhpconsoleComponent extends CBitrixComponent implements Controllerable, Errorable
{
    protected ErrorCollection $errorCollection;

    private bool $hasAccess;
    private const COMPONENT_NAME = 'wl:phpconsole';

    private static string $dataPath;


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
     * Check access
     * @return void
     * @throws Exception
     */
    private function checkAccess(): void {
        if (!$this->hasAccess) {
            throw new Exception(Loc::getMessage('ACCESS_DENIED'), 1);
        }
    }

    /**
     * Check index for existence
     * @param string &$indexFile - return file path
     * @return bool
     */
    private static function checkIndex(&$indexFile = ''): bool {
        $file = self::$dataPath . '/index.json';
        if (file_exists($file)) {
            $indexFile = $file;
        }
        return file_exists($file);
    }

    /**
     * Get index (load file contents)
     * @return array
     */
    private static function getIndex(): array {
        if (!self::checkIndex($indexFile)) {
            return [];
        }
        $content = file_get_contents($indexFile);
        return $content ? Json::decode($content) : [];
    }

    /**
     * Check file ID for existence
     * @param string $fileId - file ID
     * @param string &$fileName - file path
     * @return bool
     */
    private static function checkFileById(string $fileId, string &$fileName = ''): bool {
        $fileName = self::$dataPath . '/' . $fileId . '.txt';
        return file_exists($fileName);
    }

    /**
     * Get file by ID
     * @param string $fileId - file ID
     * @return string
     */
    private static function getFileDataById(string $fileId): string|false {
        if (!self::checkFileById($fileId, $fileName)) {
            return '';
        }
        return file_get_contents($fileName);
    }

    /**
     * Set index (save file)
     * @param array $data
     * @return void
     */
    private static function setIndex(array $data): void {
        self::checkIndex($indexFile);
        file_put_contents($indexFile, Json::encode($data));
    }

    /**
     * Create file ID
     * @return string
     */
    private static function createFileId(): string {
        return uniqid('php_');
    }


    /**
     * Load index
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
     * Load file
     * @global $_REQUEST =
     * [
     *   'FILE_ID' => file ID
     * ]
     * @return string
     * @throws Exception
     */
    public function loadFileAction(): string
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        $index = self::getIndex();
        if ($res = $index[$request['FILE_ID']]) {
            $contents = self::getFileDataById($request['FILE_ID']);
            if ($contents === false) {
                throw new Exception(Loc::getMessage('FILE_CONTENTS_NOT_FOUND'), 2);
            }

            $file = [];
            if (!empty($res['TITLE'])) {
                $file[] = "//title: " . $res['TITLE'];
            }
            if (!empty($res['FILE_ID'])) {
                $file[] = "//fileId: " . $res['FILE_ID'];
            }
            $file[] = $contents;

            $res['FILE_CONTENTS'] = implode("\n", $file);
            return Json::encode($res);
        }
        throw new Exception(Loc::getMessage('FILE_ID_NOT_FOUND'), 3);
    }

    /**
     * Save file
     * @global $_REQUEST =
     * [
     *   'FILE_DATA' => file data
     * ]
     * @return void
     * @throws Exception
     */
    public function saveFileAction(): void
    {
        $this->checkAccess();
        $request = Application::getInstance()->getContext()->getRequest();

        $arFileData = preg_split('\n', $request['FILE_DATA']);
        $title = '';
        $strTitle = current($arFileData);
        if (preg_match('~^\s*//title:\s*(.*)\s*$~', $strTitle, $matches)) {
            $title = trim($matches[1]);
            array_shift($arFileData);
        }
        $fileId = '';
        $strFileId = current($arFileData);
        if (preg_match('~^\s*//fileId:\s*(.*)\s*$~', $strFileId, $matches)) {
            $fileId = trim($matches[1]);
            array_shift($arFileData);
        }

        $index = self::getIndex();
        if ($fileId && $index[$fileId]) {
            $index[$fileId]['TITLE'] = $title;
        } else {
            $fileId = self::createFileId();
            $index[$fileId] = [
                'TITLE' => $title,
                'FILE_ID' => $fileId,
                'DESCRIPTION' => '',
            ];
        }
        self::setIndex($index);

        self::checkFileById($fileId, $fileName);
        file_put_contents($fileName, implode("\n", $arFileData));
    }

    /**
     * Delete log files
     * @global $_REQUEST = [
     *   'PATH' => log folder for LogManager logger
     *   'FILE_IDS' => [] log file IDs for LogManager logger
     * ]
     * @return bool
     * @throws Exception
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
