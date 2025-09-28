<!-- BEGIN form -->
<style>
	.img-block IMG{
		width: 300px;
	}
	.paddig-input-10{
		padding: 10px;
	}
</style>
<div class="content">
	<h1>Опции</h1>
	<form action="{form.ACTION}" method="post" enctype="multipart/form-data">
	<button class="btn waves-effect waves-light" type="submit" name="sbmt">Сохранить
	    <i class="material-icons right">send</i>
	</button>
	<div class="row card" style="padding-top: 30px">
		<div class="col s12 b-user_add">
			<ul class="tabs">
				<li class="tab col s1"><a href="#main">robots.txt и sitemap.xml</a></li>
				<li class="tab col s1"><a href="#rss">TURBO страницы</a></li>
				<li class="tab col s1"><a href="#metrics">Счетчики</a></li>
				<li class="tab col s1"><a href="#icon">Favicon</a></li>
				<li class="tab col s1"><a href="#og">Open Graph</a></li>
				<li class="tab col s1"><a href="#doc">Пользовательские соглашения</a></li>
			</ul>
		</div>
		<div id="main" class="col s12 padding-bottom">
			<div class="field">
				<label for="text">
					{AD_CONTENT} robots.txt:
				</label>
				<textarea name="text" id="text" class="materialize-textarea">{form.TEXT}</textarea>
			</div>

			<div class="field">
				<label for="sitemap">
					{AD_CONTENT} sitemap.xml:
				</label>
				<textarea name="sitemap" id="sitemap" class="materialize-textarea">{form.SITEMAP}</textarea>
			</div>
		</div>
		<div id="rss" class="col s12 padding-bottom">
			<div class="field">
				<label for="text">
					Содержимое rss.xml:
				</label>
				<textarea name="rss" id="text" class="materialize-textarea">{form.RSS}</textarea>
			</div>
		</div>
		<div id="metrics" class="col s12 padding-bottom">
			<div class="field">
				<label for="yandex_m">
					Код счетчика Яндекс.Метрики:
				</label>
				<textarea name="yandex_m" id="yandex_m" class="materialize-textarea">{form.YANDEX_METRIC}</textarea>
			</div>
			<div class="field">
				<label for="metrics">
					Код других счетчиков:
				</label>
				<textarea name="metrics" id="metrics" class="materialize-textarea">{form.METRICS}</textarea>
			</div>
		</div>
                        
		<div id="icon" class="col s12 padding-bottom">
			<div class="field col s3">
				<div class="input-field card paddig-input-10" style="margin-top: 3rem">
					<!-- BEGIN icon -->
					<div class="img-block row">
						<img class="current_img" data-position="right"
							 src="{form.icon.SRC}" alt="Текущее изображение"/>
					</div>
					<div class="row">
						<input type="checkbox" name="del_favicon" id="del_favicon"/>
						<label for="del_favicon" data-position="right">
							Удалить текущее изображение
						</label>
					</div>
					<!-- END icon -->
					<div class="row paddig-input-10">
						<label style="top:-2rem" for="favicon">Favicon в формате png:</label>
						<input type="file" name="favicon"
							   id="favicon"
							   data-delay="50" data-position="right"/>
					</div>

				</div>

			</div>
            <div class="field col s3">
                <div class="input-field card paddig-input-10" style="margin-top: 3rem">
                    <label style="top:-2rem" for="theme_color">Цвет панели Chrome</label>

                    <input type="color" id="theme_color"
                           name="theme_color"
                           value="{form.THEME_COLOR}">

                </div>
            </div>
            <div class="field col s3">
                <div class="input-field card paddig-input-10" style="margin-top: 3rem">
                    <!-- BEGIN icon_svg -->
                    <div class="img-block row">
                        <img class="current_img" data-position="right"
                             src="{form.icon_svg.SRC}" alt="Текущее изображение"/>
		    </div>
		    <div class="row">
			<input type="checkbox" name="del_favicon_svg" id="del_favicon_svg"/>
		 	<label class="tooltipped" for="del_favicon_svg" data-position="right">
		 	    Удалить текущее изображение
		 	</label>
		    </div>
                    <!-- END icon_svg -->
                    <div class="row paddig-input-10">
                        <label style="top:-2rem" for="favicon_svg">Favicon в формате svg:</label>
                        <input type="file" name="favicon_svg"
                               id="favicon_svg"
                               data-delay="50" data-position="right"/>
                    </div>

                </div>
            </div>
            <div class="field col s3">
                <div class="input-field card paddig-input-10" style="margin-top: 3rem">
                    <label style="top:-2rem" for="safari_color">Цвет панели Safari</label>

                    <input type="color" id="safari_color"
                           name="safari_color"
                           value="{form.SAFARI_COLOR}">

                </div>
            </div>
		</div>
            
        <div id="og" class="col s12 padding-bottom">
            <div class="field col s3">
                <div class="input-field card paddig-input-10" style="margin-top: 3rem">
                    <!-- BEGIN og_img -->
                    <div class="img-block row">
                        <img class="current_img" data-position="right"
                         src="{form.og_img.SRC}" alt="Текущее изображение"/>
                    </div>
                    <div class="row">
                        <input type="checkbox" name="del_og_img" id="del_og_img"/>
                        <label class="tooltipped" for="del_og_img" data-position="right">
		    				Удалить текущее изображение
                        </label>
                    </div>
                    <!-- END og_img -->
                    <div class="row paddig-input-10">
                        <label style="top:-2rem" for="og_img">Изображение Open Graph:</label>
                        <input type="file" name="og_img"
                           id="fog_img"
                           data-delay="50" data-position="right"/>
                    </div>
                </div>
            </div>
        </div>
		<div id="doc" class="col s12 padding-bottom">
			<div class="input-field file-field card-panel" style="margin-top: 3rem">
				<label style="top:-2rem" for="">Политика конфиденциальности</label>
				<div class="btn">
					<span>Файл</span>
					<input type="file" name="politic" value="">
				</div>
				<div class="file-path-wrapper">
					<input class="file-path validate" type="text" value="{form.POLITIC}">
				</div>
				<!-- BEGIN politic -->
				<div>
					<input type="checkbox" name="del_politic"
						id="del_politic" value="ok"/>
					<label class="tooltipped" for="del_politic" data-position="right">
						Удалить текущий файл
					</label>
				</div>
				<!-- END politic -->
			</div>
			<div class="input-field file-field card-panel" style="margin-top: 3rem">
					<label style="top:-2rem" for="">Пользовательское соглашение</label>
					<div class="btn">
						<span>Файл</span>
						<input type="file" name="terms_use" value="">
					</div>
					<div class="file-path-wrapper">
						<input class="file-path validate" type="text" value="{form.TERM_USER}">
					</div>
					<!-- BEGIN terms_use -->
					<div>
						<input type="checkbox" name="del_terms_use"
							id="del_terms_use" value="ok"/>
						<label class="tooltipped" for="del_terms_use" data-position="right">
							Удалить текущий файл
						</label>
					</div>
					<!-- END terms_use -->
				</div>
		</div>
	</div>
	<button class="btn waves-effect waves-light" type="submit" name="sbmt">Сохранить
	    <i class="material-icons right">send</i>
	</button>
	</form>
</div>
<!-- END form -->