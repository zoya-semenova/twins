formElem.onsubmit = async (e) => {
    e.preventDefault();

    let formData = new FormData(formElem);
    formData.append('import', 'ok');

    let preloaderEl = document.getElementById('preloader');
    preloaderEl.classList.remove('hidden');
    preloaderEl.classList.add('visible');

    fetch('/admin/module.php/?load=redirect&action=import', {
      method: 'POST',
      body: formData,
    }).then(function(response) {
        preloaderEl.classList.remove('visible');
        preloaderEl.classList.add('hidden');
            if (response.ok) {
                response.json().then(function(json) {
                    var block = document.querySelector('.ready');
                    if(json.error){
                        block.innerHTML = `<p>Неверный формат файла</p>`;
                    }else{
                        block.innerHTML = `<p>Обновлено ${json.redirect_update} ${declension(json.redirect_update, ["редирект","редиректа","редиректов"])}</p>`+
                            `<p>Добавлено ${json.redirect_create} ${declension(json.redirect_create, ["редирект","редиректа","редиректов"])}</p>`;
                    }
                    
                    let falseRedirectArray = json.false_data;
                    console.log(falseRedirectArray);

                    let falseBlock = document.getElementsByClassName('j-table-false')[0];
                    falseBlock.querySelector('.j-falseRedirect').innerHTML = "";
                    if(falseRedirectArray.length != 0){
                        falseBlock.style.display = "block";
                        falseRedirectArray.forEach(function(item) {
                            getBlockRedirects(item);
                        });
                    }
                    else {
                        falseBlock.style.display = "none";
                    }
                });
                
            }
    });
}; 



function getBlockRedirects(param){
    let modalItem = document.createElement('tr');
    modalItem.innerHTML = `
            <td>${param.request}</td>
            <td>${param.redirect}</td>
    `;
    document.querySelector('.j-falseRedirect').appendChild(modalItem);
} 

function declension (number, titles){
    let cases = [1, 0, 2, 2, 2, 1]
    return titles[ (number % 100 > 4 && number % 100 < 20) ? 1 : cases[(number % 10 < 5) ? number % 10 : 5] ]
}

