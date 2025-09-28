formElem.onsubmit = async (e) => {
    e.preventDefault();

    let formData = new FormData(formElem);
    formData.append('import', 'ok');

    fetch('/admin/module.php/?load=import&action=import', {
      method: 'POST',
      body: formData,
    }).then(function(response) {
            if (response.ok) {
                response.json().then(function(json) {
                    var block = document.querySelector('.ready');
                    if(json.error){
                        block.innerHTML = `<p>Неверный формат файла</p>`;
                    }else{
                        block.innerHTML = `<p>Обновлено ${json.flat_update} ${declension(json.flat_update, ["Квартира","Квартир","Квартир"])}</p>`;
                    }
                    
                    let falseFlatArray = json.fileFlat;
                    console.log(falseFlatArray);
                    if(falseFlatArray.length != 0){
                        document.getElementsByClassName('j-table-false')[0].style.display = "block";
                        falseFlatArray.forEach(function(item) {
                            getBlockFlats(item);
                        });
                    }
                });
                
            }
    });
}; 



function getBlockFlats(param){

let modalItem = document.createElement('tr');
let falseRoom = typeof param.false_room != 'undefined' ? `<span>Комнат (${param.false_room})</span>` : '';
let falseFloor = typeof param.false_floor != 'undefined' ? `<span>Этаж (${param.false_floor})</span>` : '';
let othersFalse = falseRoom == '' && falseFloor == '' ? `<span>Неверный номер квартиры (${param.flat.num})</span>` : '';

modalItem.innerHTML = `

            <td>${param.flat.num}</td>
            <td>${param.flat.floor}</td>
            <td>${param.flat.room}</td>
            <td>
                ${falseRoom}
                ${falseFloor}
                ${othersFalse}
            </td>
`;

    document.querySelector('.j-falseFlat').appendChild(modalItem);
} 

function declension (number, titles){
    let cases = [1, 0, 2, 2, 2, 1]
    return titles[ (number % 100 > 4 && number % 100 < 20) ? 1 : cases[(number % 10 < 5) ? number % 10 : 5] ]
}

