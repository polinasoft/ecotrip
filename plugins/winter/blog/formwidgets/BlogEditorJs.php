<?php namespace Winter\Blog\FormWidgets;

use Backend\Classes\FormWidgetBase;
use Exception;
use Input;
use Lang;
use Response;
use System\Models\File;
use SystemException;
use Validator;
use ValidationException;

class BlogEditorJs extends FormWidgetBase
{
    protected $defaultAlias = 'blogeditorjs';

    public function init()
    {
        $this->checkImageUploadPostback();
    }

    public function render()
    {
        $this->prepareVars();
        return $this->makePartial('blogeditorjs');
    }

    public function prepareVars()
    {
        $this->vars['field'] = $this->formField;
        $this->vars['value'] = $this->getLoadValue();
        $this->vars['sessionKey'] = $this->sessionKey;
    }

    protected function loadAssets()
    {
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/editorjs@2.31.6');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/header@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/quote@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/delimiter@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/code@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/table@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/checklist@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/nested-list@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/marker@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/inline-code@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/embed@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/@editorjs/image@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/editorjs-drag-drop@latest');
        $this->addJs('https://cdn.jsdelivr.net/npm/editorjs-undo@latest');

        $this->addCss('css/blogeditorjs.css');
        $this->addJs('js/blogeditorjs.js');
    }

    protected function checkImageUploadPostback()
    {
        if (!post('X_BLOG_EDITORJS_IMAGE_UPLOAD')) {
            return;
        }

        $uploadedFileName = null;

        try {
            $uploadedFile = Input::file('image') ?: Input::file('file');

            if ($uploadedFile) {
                $uploadedFileName = $uploadedFile->getClientOriginalName();
            }

            $validationRules = ['max:' . File::getMaxFilesize(), 'mimes:jpg,jpeg,bmp,png,gif,webp'];
            $validation = Validator::make(
                ['file_data' => $uploadedFile],
                ['file_data' => $validationRules]
            );

            if ($validation->fails()) {
                throw new ValidationException($validation);
            }

            if (!$uploadedFile || !$uploadedFile->isValid()) {
                throw new SystemException(Lang::get('cms::lang.asset.file_not_valid'));
            }

            $fileRelation = $this->model->content_images();

            $file = new File();
            $file->data = $uploadedFile;
            $file->is_public = true;
            $file->save();

            $fileRelation->add($file, $this->sessionKey);

            $result = [
                'success' => 1,
                'file' => [
                    'url' => $file->getPath(),
                ],
            ];

            $response = Response::json($result);
            $this->controller->setResponse($response);
        } catch (Exception $ex) {
            $message = $uploadedFileName
                ? Lang::get('cms::lang.asset.error_uploading_file', ['name' => $uploadedFileName, 'error' => $ex->getMessage()])
                : $ex->getMessage();

            $result = [
                'success' => 0,
                'message' => $message,
            ];

            $response = Response::json($result);
            $this->controller->setResponse($response);
        }
    }
}
