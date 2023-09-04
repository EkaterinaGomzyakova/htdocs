<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Application;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Error;
use Bitrix\Main\Errorable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Engine\Response\Component;
use \WL\Logs\LogManager;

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
     * Get index file name
     * @return string
     */
    private static function getFileIndex(): string {
        $file = self::$dataPath . '/index.json';
        if (file_exists($file))
            return $file;
        return '';
    }

    /**
     * Get file name for storage
     * @param string $fileName - file ID
     * @return string
     */
    private static function getFileName(string $fileName, bool $create = false): string {
        $file = self::$dataPath . '/' . $fileName . '.txt';
        if ($create || file_exists($file))
            return $file;
        return '';
    }

    /**
     * Check file ID for existence
     * @param string $fileId - file ID
     * @return bool
     */
    public static function checkFileName(string $fileId): bool {
        return !!self::getFileName($fileId);
    }

    /**
     * Check index file for existence
     * @param string $folder - simple folder name in self::LOG_PATH_GLOBAL path
     * @return bool
     */
    public static function checkFileIndex(): bool {
        return !!self::getFileIndex();
    }


    /**
     * Load log index
     * @global $_REQUEST = [
     *   'PATH' => log folder for LogManager logger
     * ]
     * @return Component|null
     * @throws Exception
     */
    public function loadIndexAction(): Component|null
    {
        if (!$this->hasAccess) {
            return null;
        }

        $request = Application::getInstance()->getContext()->getRequest();

        if (!LogManager::checkFolder($request['PATH'])) {
            throw new Exception("Log folder does not exist", 1);
        }
        if (!LogManager::checkIndex($request['PATH'])) {
            throw new Exception("Log index file does not exist", 2);
        }

        return new Component(
            self::COMPONENT_NAME,
            '',
            [
                'PAGE' => 'index',
                'PATH' => $request['PATH'],
            ]
        );
    }

    /**
     * Load log file
     * @global $_REQUEST = [
     *   'PATH' => log folder for LogManager logger
     *   'FILE_ID' => log file ID for LogManager logger
     * ]
     * @return Component|null
     * @throws Exception
     */
    public function loadLogAction(): Component|null
    {
        if (!$this->hasAccess) {
            return null;
        }

        $request = Application::getInstance()->getContext()->getRequest();

        if (!LogManager::checkFolder($request['PATH'])) {
            throw new Exception("Log folder does not exist", 1);
        }
        if (!LogManager::checkFile($request['PATH'], $request['FILE_ID'])) {
            throw new Exception("Log file does not exist", 3);
        }

        return new Component(
            self::COMPONENT_NAME,
            '',
            [
                'PAGE' => 'log',
                'PATH' => $request['PATH'],
                'FILE_ID' => $request['FILE_ID']
            ]
        );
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
            case 'index':
                $this->arResult['INDEX'] = LogManager::loadLogIndex($this->arParams['PATH']);
                break;
            case 'log':
                $this->arResult['LOG'] = LogManager::loadLogFile(
                    $this->arParams['PATH'],
                    $this->arParams['FILE_ID'],
                    true
                );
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
