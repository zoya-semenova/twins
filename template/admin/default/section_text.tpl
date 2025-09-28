<!-- BEGIN form -->
<h1>{AD_TEXT_IN_SECTION} &laquo;{form.SECTION_TITLE}&raquo;</h1>

<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
	{form.CONTENT}

	<button class="btn waves-effect waves-light" type="submit" name="s">{AD_BUTTON_SAVE}
          <i class="material-icons right">send</i>
         </button>
</form>
<!-- END form -->