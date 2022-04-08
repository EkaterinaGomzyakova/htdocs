<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<form id="checkForm" action="/local/ajax/check.php">
    <input type="hidden" name="method" value="ajax">
    <input type="hidden" name="action" value="check">
    <input type="submit" class="adm-btn-save" value="Проверка" style="margin-bottom: 15px;">
</form>

<div id="checkFormResult"></div>

<script>
    $('#checkForm').on("submit", function(e) {
        e.preventDefault();
        BX.showWait(document.querySelector('#checkFormResult'));

        $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(), // serializes the form's elements.
            success: function(data) {
                $('#checkFormResult').html(data);
            },
            complete: function() {
                BX.closeWait(document.querySelector('#checkFormResult'));
            }
        });
    });
</script>
