$(document).ready(function(){
    $('.tooltipped').each(function(){
        var tip = $(this);
        var dataToolTip = tip.data('tooltip');
        if(dataToolTip===''){
            tip.tooltip('remove');
        }
    });
 
    if($('*').is('.j-anim-ico') && $('#page-ico').length){
        var time = 300;
        
        var pages = Snap('#page-ico');
        if(pages){
            var ico = pages.select('#line_x5F_top');
            var icoBot = pages.select('#line_x5F_bot');
            var dopLine = pages.select('#dop-line'), dopLinePath ='"'+dopLine.attr('d')+'"'; 
            var dopLineNew = "M10.561,11.69c0,0-2.167-0.5-7.458,0.042";
            $('#page-ico').hover(
                function(){
                     ico.animate({ d: "M3.208,8.25c-1.268-0.27,4.416-0.264,7.5,0" }, time, mina.easein);
                     icoBot.animate({ d: "M10.5,15.042c0,0-2.167-0.5-7.458,0.042" }, time, mina.easein);
                     dopLine.animate({d:dopLineNew}, time, mina.easein);

                },
                function(){
                   ico.animate({d: "M4.51,6.077c0,0-5.674,3.753-0.566,5.636c1.41,0.521,3.356,0.265,4.369,0.459c2.095,0.399,3.311,2.155,2.671,3.643c-0.068,0.157,2.377-3.719-1.261-5.649c-2.522-1.338-4.49,0.537-5.889-0.605C3.004,8.882,3.423,7.745,4.51,6.077z" }, time, mina.easein);
                   icoBot.animate({d: "M11.252,15.76c0,0-2.169-3.863-7.503-2.791c-7.282,1.462-7.292,9.883-2.527,12.403c0.502-0.344,0.496-0.378,0.863-0.808c-0.289-0.357-0.399-0.714-0.399-0.714C-2.613,14.907,7.071,11.645,11.252,15.76z" }, time, mina.easein);
                   dopLine.animate({d:dopLinePath}, time, mina.easein);
            });
        }
        
        var users = Snap('#users');
        if(users){
            var head = users.select('#head');
            var headPath = '"'+head.attr('d')+'"';
            var headB = users.select('#headB');
            var headBPath = '"'+headB.attr('d')+'"';
            var body = users.select('#body');
            var bodyPath = '"'+body.attr('d')+'"';
            var bodyB = users.select('#bodyB');
            var bodyBPath = '"'+bodyB.attr('d')+'"';
            var serp = users.select('#serp');
            var serpPath = '"'+serp.attr('d')+'"';
            var serpB = users.select('#serpB');
            var serpBPath = '"'+serpB.attr('d')+'"';
            var fly = users.select('#fly');
            var flyPath = '"'+fly.attr('d')+'"';
            var serpNew = "M-0.177,8.405c0,0-0.908-2.98-6.417-1.874C-14.113,8.042-6.077,17.397-1.156,20c0.518-0.354-1.16-0.65-0.781-1.094c-0.298-0.369,1.25-1.406,1.25-1.406C-5.125,8.265-4.496,4.155-0.177,8.405z";
            var serpNewB = "M10.219,23.188c0,0,2.645-3.233-2.25-2.25c-6.684,1.342-2.591-1.641,1.783,0.672c0.461-0.314,0.455-0.347,0.792-0.741c-0.265-0.328-0.366-0.655-0.366-0.655C9.597,19.008,12.147,25.085,10.219,23.188z";
            var headNew = "M4.264,7.758c0-1.857,1.564-3.421,3.422-3.421s3.423,1.564,3.423,3.421c0,1.857-1.565,3.421-3.423,3.421S4.264,9.616,4.264,7.758z" ;
            var headNewB = "M10.224,7.758c0-1.857,1.564-3.421,3.422-3.421s3.421,1.564,3.421,3.421c0,1.857-1.563,3.422-3.421,3.422S10.224,9.615,10.224,7.758z";
            var bodyNew = "M7.854,12.469c-4.791,0-6.354,3.91-6.354,3.91v1.955h12.709v-1.955C14.209,16.379,12.645,12.469,7.854,12.469z";
            var bodyNewB = "M13.646,13.135c-4.791,0-6.354,3.91-6.354,3.91V19H20v-1.955C20,17.045,18.436,13.135,13.646,13.135z";
            var flyNew = "M13.518,3.025";
            $('#users').hover(
                function(){
                    serp.animate({d:serpNew}, time, mina.easein);
                    serpB.animate({d:serpNewB}, time, mina.easein);
                    head.animate({d:headNew}, time, mina.easein);
                    headB.animate({d:headNewB}, time, mina.easein);
                    body.animate({d:bodyNew}, time, mina.easein);
                    bodyB.animate({d:bodyNewB}, time, mina.easein);
                    fly.animate({d:flyNew}, time, mina.easein);
                },
                function(){
                    serp.animate({d:serpPath}, time, mina.easein);
                    serpB.animate({d:serpBPath}, time, mina.easein);
                    head.animate({d:headPath}, time, mina.easein);
                    headB.animate({d:headBPath}, time, mina.easein);
                    body.animate({d:bodyPath}, time, mina.easein);
                    bodyB.animate({d:bodyBPath}, time, mina.easein);
                    fly.animate({d:flyPath}, time, mina.easein);
                }
            );
        }
        
        var plus = Snap('#plus');
        if(plus){
            var headPlus = plus.select('#plushead');
            var headPlusPath = '"'+headPlus.attr('d')+'"';
            var plusBody = plus.select('#plusbody');
            var plusBodyPath = '"'+plusBody.attr('d')+'"';
            var plusFly = plus.select('#plusfly');
            var plusFlyPath = '"'+plusFly.attr('d')+'"';
            var plusSerp = plus.select('#plusserp');
            var plusSerpPath = '"'+plusSerp.attr('d')+'"';
            var headPlusPathNew = "M12.615,0.136";
            var plusBodyPathNew = "M10.625,13.847c-5.074,0-6.729,4.142-6.729,4.142v2.069h13.46v-2.069C17.355,17.988,15.698,13.847,10.625,13.847z";
            var plusSerpPathNew = "M6.933,9.758c0-1.857,1.564-3.421,3.422-3.421s3.42,1.564,3.42,3.421c0,1.857-1.563,3.422-3.42,3.422S6.933,11.615,6.933,9.758z";
            var plusFlyPathNew = "M6.563,20.137";
            $('#plus').hover(
                function(){ 
                    headPlus.animate({d:headPlusPathNew}, time, mina.easein);
                    plusBody.animate({d:plusBodyPathNew}, time, mina.easein);
                    plusFly.animate({d:plusFlyPathNew}, time, mina.easein);
                    plusSerp.animate({d:plusSerpPathNew}, time, mina.easein);
                },
                function(){
                    headPlus.animate({d:headPlusPath}, time, mina.easein);
                    plusBody.animate({d:plusBodyPath}, time, mina.easein);
                    plusFly.animate({d:plusFlyPath}, time, mina.easein);
                    plusSerp.animate({d:plusSerpPath}, time, mina.easein);
                }
            );
        }
        
        var templ = Snap('#templ');
        if(templ){
            var templHead = templ.select('#templhead');
            var templHeadPath = '"'+templHead.attr('d')+'"';
            var templBot = templ.select('#templbot');
            var templBotPath = '"'+templBot.attr('d')+'"';
            var templBody = templ.select('#templbody');
            var templBodyPath = '"'+templBody.attr('d')+'"';
            var templHeadNew = "M11.103,2.028c0,0-5.492,3.632-0.548,5.454c1.364,0.503,3.248,0.256,4.229,0.443c2.026,0.387,3.203,2.086,2.584,3.525c-0.065,0.153,2.301-3.599-1.221-5.467c-2.439-1.295-4.345,0.521-5.697-0.584C9.645,4.742,10.05,3.642,11.103,2.028z";
            var templBotNew = "M4.385,19.811c0,0-4.632-0.922-4.957-2.061s2.384-4.398,11.236-5.516c15.156-1.912,3.781,7.293-1.96,10.887c-9.44,5.906-6.53,8.094-6.53,8.094s-3.82-2.023,3.466-8.463c7.287-6.438,7.411-7.619,6.154-8.236c-1.257-0.619-4.691-1.393-8.999,1.03C-1.513,17.969,1.114,18.98,4.385,19.811z";
            var templBodyNew = "M17.545,11.47c0,0-2.1-3.739-7.262-2.702c-7.046,1.416-7.058,9.564-2.445,12.003c0.486-0.334,0.48-0.367,0.835-0.782c-0.28-0.347-0.387-0.69-0.387-0.69C4.127,10.645,13.498,7.487,17.545,11.47z";
            $('#templ').hover(
                function(){
                    templHead.animate({d:templHeadNew}, time, mina.easein);
                    templBot.animate({d:templBotNew}, time, mina.easein);
                    templBody.animate({d:templBodyNew}, time, mina.easein);
                },
                function(){
                    templHead.animate({d:templHeadPath}, time, mina.easein);
                    templBody.animate({d:templBodyPath}, time, mina.easein);
                    templBot.animate({d:templBotPath}, time, mina.easein);
                }
            );
        }

        var robot = Snap('#robot');
        if(robot){
            var circl = robot.select('#circl');
            var circlPath = '"'+circl.attr('d')+'"';
            var circlPathNew = "M0.491,7.536c2.627,1.471,2.699,3.423,0.003,4.934c-0.131,0.072-0.192,0.248-0.134,0.386l0.806,1.946c0.148,0.354,5.328-1.534,3.858,3.666c-0.041,0.146,0.039,0.312,0.179,0.369l1.947,0.807C7.29,19.7,7.463,19.64,7.538,19.509c1.508-2.697,3.46-2.629,4.933-0.003c0.073,0.133,0.246,0.193,0.386,0.135l1.946-0.808c0.141-0.056,0.223-0.223,0.18-0.368c-0.839-2.973,0.588-4.305,3.487-3.488c0.145,0.042,0.312-0.041,0.368-0.18l0.806-1.946c0.059-0.14-0.002-0.313-0.134-0.388c-2.698-1.507-2.626-3.461-0.002-4.933c0.134-0.072,0.192-0.247,0.133-0.387l-0.807-1.946c-0.056-0.14-0.223-0.219-0.368-0.179c-2.974,0.842-4.305-0.588-3.487-3.486c0.039-0.146-0.041-0.311-0.181-0.369l-1.946-0.805c-0.141-0.059-0.314,0.002-0.389,0.133c-1.506,2.697-3.46,2.629-4.931,0.002C7.458,0.361,7.284,0.301,7.144,0.358L5.681,0.965L5.198,1.166C5.059,1.224,4.978,1.39,5.019,1.534c0.819,2.898-0.516,4.329-3.488,3.49c-0.144-0.041-0.31,0.039-0.368,0.179L0.357,7.148C0.3,7.288,0.36,7.463,0.491,7.536L0.491,7.536z M12.436,4.119c3.247,1.344,4.789,5.067,3.445,8.314c-1.344,3.246-5.065,4.79-8.313,3.446S2.777,10.813,4.12,7.567C5.464,4.319,9.188,2.775,12.436,4.119z";
            $('#robot').hover(
                function(){ 
                    circl.animate({d:circlPathNew}, time, mina.easein);
                },
                function(){
                    circl.animate({d:circlPath}, time, mina.easein);
                }
            );
        }
    }  
    
    $('.j-card').not('.__no-follow').click(function(){
        var href = $(this).find('.title a').attr('href');
        window.location.href = href;
    });
    $('.j-admin-menu li').each(function(){  
        var obj  = $(this);
        var dropMenuEl = obj.find('.dropdown-content');
        var dropMenu  = dropMenuEl.html();
        if(dropMenu !== undefined){
            var id = obj.index();
            obj.find('.first-link').addClass('dropdown-button');
            var dataId = 'dropdownadmin'+id;
            obj.find('.first-link').attr('data-activates', dataId);
            dropMenuEl.attr('id', dataId);
        }
    });
    $('.dropdown-button').dropdown({
        inDuration: 300,
        outDuration: 225,
        constrain_width: false, // Does not change width of dropdown to that of the activator
        hover: true, // Activate on hover
        gutter: 1, // Spacing from edge
        belowOrigin: true, // Displays dropdown below the button
        alignment: 'left' // Displays dropdown with edge aligned to the left of button
    });
    $(".toggle-add").click(function() {
        $(this).toggleClass('active');
        $(this).next(".additionals").slideToggle("slow");
    });

    $('select').material_select();
    $('#date').datepicker($.datepicker.regional["ru"]);
    $('.date').bootstrapMaterialDatePicker({weekStart : 0, time: false, lang : 'ru', switchOnClick:true, format : 'DD/MM/YYYY' });
    $('.datetime').bootstrapMaterialDatePicker({weekStart : 0, time: true, lang : 'ru', switchOnClick:true, format : 'DD/MM/YYYY HH:mm' });

    if ($('#metric-error').length) {
        $('#metric-error').openModal();
    }

    $('.select-dropdown LI').on('click', function(){
        $(this).closest('.select-wrapper').find('UL').hide();
        $(this).closest('.select-wrapper').find('UL').removeClass('active');
        $(this).closest('.select-wrapper').find('INPUT').removeClass('active');
        $(this).removeClass('selected'); 
    }); 


var instructButton = document.querySelector(".j-instruct-success");
if (instructButton) {
    instructButton.addEventListener("click", function(e) {
        e.preventDefault();
        let formData = new FormData();
        let topTextarea = document.getElementById('instruct1');
        let bottomTextarea = document.getElementById('instruct2');
        let textTop = tinymce.get("instruct1").getContent();
        let textBottom = tinymce.get("instruct2").getContent();
        let getParam = window.location.search;
        
        formData.append(topTextarea.name, textTop);
        formData.append(bottomTextarea.name, textBottom);
        formData.append('module_path',getParam.substring(1));
        formData.append('instruct', 'ok');
         fetch('/admin/instruct.php/', {
              method: 'POST',
              body: formData,
        }).then(function(response) {
            if (response.ok) {
                response.json().then(function(json) {
                    let button = document.querySelector('.j-instruct-success');
                    button.innerHTML = 'Сохранено';
                });
            }
        });
    });
}
    const frontBuildNotice = document.querySelector('.front-build-notice')

    if (frontBuildNotice) {
        const needRebuild = localStorage.getItem('need-rebuild')
        if (needRebuild) {
            frontBuildNotice.classList.add('__visible')
        }
        window.addEventListener('click', (event) => {
            if (event.target.tagName === 'BUTTON' && event.target.innerText.toLowerCase().includes('сохранить')) {
                localStorage.setItem('need-rebuild', 'true')
            }
        })
    }

    const frontBuildInfo = document.querySelector('.front-build')
    
    if (frontBuildInfo) {
        const frontBuildHead = frontBuildInfo.querySelectorAll('.front-build_head')
        ;[...frontBuildHead].forEach(frontBuildHeadItem => {
            frontBuildHeadItem.addEventListener('click', toggleFrontBuildInfo)
        })

        function toggleFrontBuildInfo () {
            frontBuildInfo.classList.toggle('__open')
        }
    }

    const frontBuildRun = document.querySelectorAll('.front-build-run')

    if (frontBuildRun.length > 0) {
        const url = frontBuildRun[0].querySelector('a').href
        const frontBuildProgress = frontBuildInfo.querySelectorAll('.front-build_head_progress')
        const frontBuildHeadProgress = frontBuildInfo.querySelector('.front-build_head.__progress')
        const progressScale = [
            { text: 'start build', progress: 10 },
            { text: 'concurrently -k -s first', progress: 20 },
            { text: 'Server listening', progress: 30 },
            { text: 'Generating output', progress: 40 },
            { text: 'Generating output', progress: 50 },
            { text: 'Static manifest generated', progress: 90 },
            { text: 'exited with code 0', progress: 100 }
        ]
        let progress = 0
        const updateProgress = (text = '', implicitProgress = null) => {
            if (implicitProgress !== null) {
                progress = implicitProgress
            } else {
                progressScale.forEach(scaleItem => {
                    if (text.includes(scaleItem.text) && progress < scaleItem.progress) {
                        progress = scaleItem.progress
                    }
                })
            }
            ;[...frontBuildProgress].forEach(progressItem => {
                progressItem.innerText = `${progress}%`
            })
            frontBuildHeadProgress.style = `
                -webkit-mask-position: -${progress}%;
                webkit-mask-position: -${progress}%;
            `
        }
        function openFrontBuildInfo () {
            frontBuildInfo.classList.add('__visible')
        }
        function closeFrontBuildInfo () {
            if (!frontBuildHeadProgress.classList.contains('__open')) {
                frontBuildInfo.classList.remove('__visible')
                frontBuildHeadProgress.removeEventListener('click', delayedCloseInfo)
                setTimeout(() => {
                    updateProgress('', 0)
                }, 500)
            }
        }
        function delayedCloseInfo () {
            setTimeout(closeFrontBuildInfo, 2000)
        }
        function buildHandler (e) {
            localStorage.removeItem('need-rebuild')
            frontBuildNotice && frontBuildNotice.classList.remove('__visible')
            openFrontBuildInfo()
            const frontBuildContent = frontBuildInfo.querySelector('.front-build_content')
            e.preventDefault()
            e.stopPropagation()
            const updateContent = (content) => {
                frontBuildContent.innerText = content
                frontBuildContent.scrollTop = frontBuildContent.scrollHeight
                updateProgress(content)
            }
            
            const request = new XMLHttpRequest()
            request.onload = (e) => {
                updateContent(request.responseText)
                if (frontBuildInfo.classList.contains('__open')) {
                    frontBuildHeadProgress.addEventListener('click', delayedCloseInfo)
                } else {
                    closeFrontBuildInfo()
                }
            }
            request.onreadystatechange = (e) => {
                if (request.readyState === 3) {
                    updateContent(request.responseText)
                }
            }
            request.withCredentials = true
            request.open('GET', url + '/')
            request.send()
        }
        ;[...frontBuildRun].forEach(buildButton => {
            buildButton.addEventListener('click', buildHandler)
        })
    }

});

