<?php
    $fieldId = $field->getId();
    $holderId = $fieldId . '-holder';
?>

<div
    class="blogeditorjs"
    data-control="blogeditorjs"
    data-session-key="<?= e($sessionKey) ?>"
    data-field-id="<?= e($fieldId) ?>"
    data-holder-id="<?= e($holderId) ?>"
>
    <textarea
        id="<?= e($fieldId) ?>"
        name="<?= e($field->getName()) ?>"
        style="display:none"
    ><?= e($value) ?></textarea>

    <div id="<?= e($holderId) ?>" class="blogeditorjs__holder"></div>
</div>

