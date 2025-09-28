<!-- BEGIN form -->
<h1>{AD_CHANGE_PASSWORD_TITLE}</h1>

<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
	<div class="field">
		<label for="old_password">
			{AD_CURRENT_PASSWORD}:
		</label>
		<input type="password" name="old_password" id="old_password" />
		<span class="hint">
			{AD_CURRENT_PASSWORD_HINT}.
		</span>
	</div>

	<div class="field">
		<label for="password">
			{AD_NEW_PASSWORD}:
		</label>
		<input type="password" name="password" id="password" />
		<span class="hint">
			{AD_NEW_PASSWORD_HINT}.
		</span>
	</div>

	<div class="field">
		<label for="password_confirm">
			{AD_CONFIRM_PASSWORD}:
		</label>
		<input type="password" name="password_confirm" id="password_confirm" />
		<span class="hint">
			{AD_CONFIRM_PASSWORD_HINT}
		</span>
	</div>

	<input type="submit" name="sbmt" value="{AD_BUTTON_SAVE}" class="button" />
</form>
<!-- END form -->