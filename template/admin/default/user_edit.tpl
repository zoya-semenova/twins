<!-- BEGIN form -->
<h1>{AD_EDITING_USER}</h1>

<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
    <div class="row">
  <div class="col s6 b-permanent-height card">
    <div class="col s12 b-user_add">
      <ul class="tabs">
        <li class="tab col s1"><a href="#main" class="active" >{AD_COMMON_SETTINGS}</a></li>
        <li class="tab col s1"><a href="#acsess">{AD_ACCESS_SETTINGS}</a></li>
      </ul>
    </div>
     <div id="main" class="col s12">
        <div class="field row">
             <div class="input-field col s8">
                <input  type="text" class="validate tooltipped" name="login" id="login" value="{form.LOGIN}" data-position="right" data-delay="50" data-tooltip="{AD_LOGIN_EMAIL_ADDRESS_TOOLTIP}">
                <label for="login">{AD_LOGIN_EMAIL_ADDRESS}:</label>
              </div>
	</div>
        <div class="field row">
             <div class="input-field col s8">
                <input  type="password" class="validate tooltipped" name="password" id="password" value="" data-position="right" data-delay="50" data-tooltip="{AD_NEW_PASSWORD_HINT}">
                <label for="password">{AD_NEW_PASSWORD}:</label>
              </div>
	</div>
	<div class="field row">
             <div class="input-field col s8">
                <input  type="password" class="validate tooltipped" name="password_confirm" id="password_confirm" value="" data-position="right" data-delay="50" data-tooltip="{AD_CONFIRM_PASSWORD_HINT}">
                <label for="password_confirm">{AD_CONFIRM_PASSWORD}:</label>
              </div>
	</div>
        <div class="field row">
             <div class="input-field col s8">
                <input  type="text" class="validate tooltipped" name="name" id="name" value="{form.NAME}" data-position="right" data-delay="50" data-tooltip="{AD_FIO_TOOLTIP}">
                <label for="name">{AD_FIO}:</label>
              </div>
	</div>
	 <div class="field row">
             <div class="input-field col s8">
                <input  type="text" class="validate" name="company" id="company" value="{form.COMPANY}">
                <label for="company">{AD_COMPANY}:</label>
              </div>
	</div>
        <div class="field row">
             <div class="input-field col s8">
                <input  type="text" class="validate" name="phone" id="phone" value="{form.PHONE}">
                <label for="phone">{AD_PHONE}:</label>
              </div>
	</div>
    </div>   
   <div id="acsess" class="col s12">
    
		<!-- BEGIN access -->
		<h4>{form.access.TITLE}</h4>

		<!-- BEGIN item -->
		<div class="field">
                    <!-- BEGIN checkbox -->
		    <!-- BEGIN unchecked -->
                     <input type="checkbox" class="filled-in" name="access[{form.access.NAME}][{form.access.item.NAME}]" id="access_{form.access.NAME}_{form.access.item.NAME}"  />
                     <!-- END unchecked -->
		      <!-- BEGIN checked -->
                      <input type="checkbox" class="filled-in" name="access[{form.access.NAME}][{form.access.item.NAME}]" id="access_{form.access.NAME}_{form.access.item.NAME}" checked />
                      <!-- END checked -->
		      <!-- END checkbox -->
                     <label class="tooltipped" for="access_{form.access.NAME}_{form.access.item.NAME}" data-position="right" data-delay="50" 
                                                                                                                            <!-- BEGIN hint -->
                                                                                                                            data-tooltip="{form.access.item.HINT}"
                                                                                                                            <!-- END hint -->
                                                                                                                            >{form.access.item.TITLE}</label>
			
		</div>
		<!-- END item -->
		<!-- END access -->
	
    </div>
    
  </div>
    <div class="col s6"></div>   
    </div>
                                                                                                                         
  <button class="btn waves-effect waves-light" type="submit" name="sbmt">{AD_BUTTON_SAVE}
    <i class="material-icons right">send</i>
  </button>
</form>


<!-- END form -->