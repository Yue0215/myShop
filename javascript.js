let coverNav,coverSet = false,shrink= 0,tryTime=0,amount=1,login,scrollY;
let primaryColor="#543c26";
let secondaryColor="#ebe1d6";
//購物車頁總金額調整
function totalAmount(){
    let amount=0;
    if($('span[class^="opt"]').length>1){
        $('span[class^="opt"]').each(function(){
            amount+=Number($(this).text());
        });
    }
    if($('span[class^="single"]'.length>1)){
        $('span[class^="single"]').each(function(){
            amount+=Number($(this).text());
        });
    }

    $("#totalamount").text(amount/2);
}
$(document).ready(function () {
    //回上頁+麵包屑
    // let title = document.title;
    // fetch("current_place.php", {
    //     method: "POST",
    //     headers: { "Content-Type": "application/x-www-form-urlencoded" },
    //     body: "title=" + encodeURIComponent(title)
    // });
    // let footer=$(".footer").height();
    // $(".coverFooter").css("height",`${footer}px`);
//記得優化
    $(".coverPwd").hide();
    $(".correct").hide()
    $("#register").show();
    $("#login").hide();
    $(".type").hide();
    
    $($(".nav-item svg")).attr("fill",secondaryColor);
    $(".bi-sliders").attr("fill",primaryColor);
    //收藏、加入購物車、資料修改自動回滾
    let savedY = sessionStorage.getItem("scrollY"), like=sessionStorage.getItem("like");
    if (savedY !== null) {
        if(String(window.location.href).includes('?like')){
            window.setTimeout( function(){
                Swal.fire({
                    title: `商品收藏成功!`,
                    icon: "success",
                    timer:1500,
                    showConfirmButton:false,
                })}
            ,500); 
            history.pushState('','',String(window.location.href).slice(String(window.location.href).indexOf('web')+4,String(window.location.href).indexOf('?like')));
        }else if(String(window.location.href).includes('?cart')){
            window.setTimeout( function(){
                Swal.fire({
                    title: `商品加入購物車!`,
                    icon: "success",
                    timer:1500,
                    showConfirmButton:false,
                });
            }
            ,500);
            // console.log(String(window.location.href).indexOf('web'));
            // console.log(String(window.location.href).slice(String(window.location.href).indexOf('web')+4,String(window.location.href).indexOf('?cart')+1));
            history.pushState('','',String(window.location.href).slice(String(window.location.href).indexOf('web')+4,String(window.location.href).indexOf('?cart')));
        }else if(String(window.location.href).includes('?edit')){
            window.setTimeout( function(){
                Swal.fire({
                    title: `資料修改成功!`,
                    icon: "success",
                    timer:1500,
                    showConfirmButton:false,
                });
            }
            ,500);
            // console.log(String(window.location.href).indexOf('web'));
            // console.log(String(window.location.href).slice(String(window.location.href).indexOf('web')+4,String(window.location.href).indexOf('?cart')+1));
            history.pushState('','',String(window.location.href).slice(String(window.location.href).indexOf('web')+4,String(window.location.href).indexOf('?cart')));
        }

        $(window).scrollTop(parseInt(savedY));
        sessionStorage.removeItem("scrollY");
    };
    //RWD
    if($(window).width()<=578){
        $(".correctBtn>button").text("修改資料");
        $(".footer>div>span").html("用心選材<br>用愛烘焙")
    }else if($(window).width()<=760){
        $(".correctBtn>button").text("修改資料");
    }else{

    };
    if($(window).width()<=578){
        $(".popHeartS").toggle();
        $(".popHeartL").toggle();
    }
    //購物車圖示顯示
    if ($(".item").width() < 190 && $(".cartBtn")!== undefined) {
        for (let i of document.getElementsByClassName("cartBtn")) {
            i.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-cart" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
            </svg>`;
        }
    } else {
        for (let i of document.getElementsByClassName("cartBtn")) {
            i.innerHTML = `加入購物車`;
        }
    };
    //回到頂端
    $(".bi-cloud-fill,.bi-chevron-up").click(function(){
        $(".bi-cloud-fill,.bi-chevron-up").fadeOut();
        window.setTimeout(function(){$(".bi-airplane-fill").show();},350);
        window.setTimeout(function(){$(".bi-airplane-fill").animate({ bottom: '300px' }, 700, "linear");
        window.scrollTo(0,0);},700);
        
    });
    //標題裝飾載入
    window.setTimeout(function(){$(".span").animate({width:"4.5em"},1000)},300) 

    //會員登入載入
    let loginURL= String(window.location.href);
    // if (location.href.includes('?')) {
    //     history.pushState({}, null, location.href.split('?')[0]);
    // }
    let para=loginURL.indexOf("wrong=1");
    if(document.getElementsByClassName("padTop")[0]){
        if(para!=-1){
            window.setTimeout(function(){                
                Swal.fire({
                    title: "帳號資訊輸入錯誤",
                    icon: "error",
                    timer:1800,
                    showConfirmButton:false,
                });
            },1500);
        }
        document.getElementsByClassName("padTop")[0].scrollIntoView( { block:"start", inline:"nearest", behavior:"smooth" },10);
        $(".padTop").css({"height":`${$(window).height()}px`,"background-color":"white"})
        .slideUp(2500);
    };
    //頁尾載入
    $(window).on("scroll", function () {
        let scrollBottom = $(document).height()-$(window).scrollTop();
        let screenHeight=screen.availHeight+400;
        let footerHeight = $(".coverFooter").height();
        if (scrollBottom < screenHeight && footerHeight > 0) {
            $(".coverFooter").stop(true, false).animate({ height: '0px' }, 1200, "linear");
        } else if (scrollBottom >= screenHeight && footerHeight === 0) {
            $(".coverFooter").stop(true, false).animate({ height: '250px' }, 500, "linear");
        }
    });
    //導覽頁控制
    $(".navbar-toggler").click(function() {
        if($(".coverNav").hasClass("invisible")){
            $(".coverNav").removeClass("invisible")
            .addClass("visible");
            $(".typeArrow")?$(".typeArrow").hide():"";
            $(".coverNoShow")?$(".coverNoShow").hide():"";
            coverNav=true;
        }else{
            $(".coverNav").removeClass("visible")
            .addClass("invisible");
            $(".typeArrow")?$(".typeArrow").show():"";
            $(".coverNoShow")?$(".coverNoShow").show():"";
            coverNav=false;
        }
        $(".navNoShow").toggle();
    });
    //搜尋畫面
    $("button[data-bs-target=\"#popsearch\"]").click(function(){
        if($(window).width()<=768){
            window.setTimeout(function(){$("button[data-bs-target=\"#navbar\"]").click()},100);
        }
    })
    //商品篩選呈現
    // $("#accordionS button,#accordion button").click(function(){

    //     document.cookie=`select=${$(this).text().trim()}`;
    //     location.reload();
    // })




    //收藏鍵
    $(".heart").click(function(){
        scrollY = $(window).scrollTop(); 
        sessionStorage.setItem("scrollY", scrollY);
        if(($(this).children("svg")).attr("fill")==="#ccc"){
            (($(this).parentsUntil(".unit_item")).find(".heart svg")).attr("fill","#d22");
            // ($(this).children("svg")).attr("fill","#d22");

            sessionStorage.setItem("like", true);
            
        }else if(($(this).children("svg")).attr("fill")==="#d22"){
            ($(this).children("svg")).attr("fill","#ccc");
            //$.session.set('save',$.session.get('save').remove(`${$(".heart>span").text()}`))
        }
    });
    //商品加入購物車
    $(".joinCart").click(function(){
        scrollY = $(window).scrollTop(); 
        sessionStorage.setItem("scrollY", scrollY);
        let cold=$(this).parents(".itemInfo:first").hasClass("cold")?"&cold=1":"";
        let price=$(this).parents(".itemInfo:first").find(".itemOpt").length>0? `opt=${$(this).parents(".itemInfo:first").find(".itemOpt.active").text()}&price=${$(this).parents(".itemInfo:first").find(".itemPrice.active").text()}`:`price=${$(this).parents(".itemInfo:first").find(".itemPrice").text()}`;
        location.assign(`item.php?type=cart&cart=${($(this).parents(".itemInfo:first").find(".itemName")).text()}&num=${$(this).parents(".itemInfo:first").find(".minus+span").text()}&${price}${cold}`);
        

        


        // if(result){
        //     price=$(this).parents(".itemInfo:first").find(".itemOpt").length>0? `opt=${$(this).parents(".itemInfo:first").find(".itemOpt.active").text()}&price=${$(this).parents(".itemInfo:first").find(".itemPrice.active").text()}`:`price=${$(this).parents(".itemInfo:first").find(".itemPrice").text()}`;
        //     location.assign(`item.php?type=cart&cart=${($(this).parents(".itemInfo:first").find(".itemName")).text()}&num=${$(this).parents(".itemInfo:first").find(".minus+span").text()}&${price}`);
        // };
        
        
        
        // console.log(`item.php?type=cart&cart=${($(this).parents("div.col-12").find(".itemname:first")).text()}&num=${$(this).parents("div.col-12").find(".minus+span").text()}`);
        //名稱、數量
        
        // console.log(($(this).parentsUntil(".unit_item")).find("h5.card-title").text());
            
         
    });
    //購物須知、會員專頁手風琴事件
    $("#terms .accordion-button,#mterms .accordion-button,#tradeinfo .tradeinfo .accordion-button,#memberInfo3 .tradeinfo .accordion-button").click(function(){
        if( $(this).attr("aria-expanded")=="false"){
            $(this).css("background-color","#fff")
            .css("color",primaryColor);
            $(this).find('svg').attr("fill",primaryColor);
        }else{
            $(this).css("background-color",primaryColor)
            .css("color",secondaryColor);
            $(this).find('svg').attr("fill",secondaryColor)
        }
        
    });
    //事件:視窗大小改變
    $(window).on("resize", function () {
        location.reload();
    });
    //事件:滑鼠滾動
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 30) {
            $(".navbar").addClass("shrink");           
            $(".navbar").animate({ paddingTop: '0.5rem', paddingBottom: '0.5rem' },5,"linear");
            $("#navbar>div>ul:first-child").animate({ marginBottom:'0.5rem' }, 5,"linear");
            
        } else {
            $(".bi-airplane-fill").hide().css("bottom","35px");
            $(".navbar").removeClass("shrink");
            $(".navbar").animate({ paddingTop: '2rem', paddingBottom: '1.5rem' }, 5,"linear");
            $("#navbar>div>ul:first-child").animate({ marginBottom: '2rem' }, 5,"linear");
            
        };
        if ( ($(this).scrollTop() > 500 && $(window).width()<=768 || $(this).scrollTop() > 1000)&& $(".bi-airplane-fill").css("display")==="none" ) {
            $(".bi-cloud-fill,.bi-chevron-up").fadeIn(500);
        }else{
            $(".bi-cloud-fill,.bi-chevron-up").fadeOut(500);
        }            
    });
    //幻燈片控制
    $("#carousel").click(function(){
        document.getElementsByClassName("news")[0].scrollIntoView( { block:"center", inline:"nearest", behavior:"smooth" },10);
    })
    //側邊欄控制
    $(".typeArrow").click(function(){
        $(".type").removeClass("d-none")
        .animate({width:'toggle'},700,"linear");
        $(".typeArrow").toggleClass("rotated"); 
        if($(".coverSet").hasClass("invisible")){
            $(".coverSet").removeClass("invisible")
            .addClass("visible");
            $(".bi-arrow-right").attr("fill",secondaryColor);
            $(".bi-arrow-right").css("backgroundColor",primaryColor);
            $(".coverNoShow").hide()
            coverSet=true;
        }else{
            $(".coverSet").removeClass("visible")
            .addClass("invisible");
            $(".bi-arrow-right").attr("fill",primaryColor);
            $(".bi-arrow-right").css("backgroundColor",secondaryColor);
            $(".coverNoShow").show()
            coverSet=false;
        }   
    });
    //回上頁
    $(".turnBack").click(function(){
        window.history.back();

    });
    //數量增減
    $(".plus").click(function(){
        const num=Number($(this).parent().find("span").text());
        if(num<10){
            $(this).parent().find("span").text(`${num+1}`);
            if($(this).parents(".card-body:first").find(".total")){
                // console.log($(this).parents(".card-body:first").next().text().trim());
                let cost=$(this).parents(".card-body:first").next().find("span").attr("class");
                $(`.${cost}`).text((Number($(this).parents(".card-body:first").next().find("span").text())/num)*(num+1));
                totalAmount();
            }
        }else{
            Swal.fire({
                title: "很抱歉<br> 相同商品單次不能購買超過10個",
                icon: "warning",
                timer:3600,
                showConfirmButton:false,
            });
        }
        
    });
    $(".minus").click(function(){
        const num=Number($(this).parent().find("span").text());
        if(num>1){
            $(this).parent().find("span").text(`${num-1}`);
            if($(this).parents(".card-body:first").find(".total")){
                // console.log($(this).parents(".card-body:first").next().text().trim());
                let cost=$(this).parents(".card-body:first").next().find("span").attr("class");
                $(`.${cost}`).text((Number($(this).parents(".card-body:first").next().find("span").text())/num)*(num-1));
                totalAmount();
            }
        }  
        
    });
    //取消收藏/購物車
    $(".xbutton").click(function(){
        Swal.fire({
            title: "確定將此物品移除嗎?",
            icon: "warning",
            confirmButtonText:"是的🥲",
            confirmButtonColor:"#543c26",
            showCancelButton:true,
            cancelButtonText:"再想想"

        }).then((result)=>{
            // console.log(window.location.pathname);
            if(result.isConfirmed){
                if(window.location.pathname==='/web/pay_cart.php'){
                    let remove=$(this).next().attr("id").split(',');
                    console.log(remove.length);
                    if(remove.length==1){
                        location.assign(`item.php?type=cartremove&remove=${remove[0]}`);
                    }else{
                        location.assign(`item.php?type=cartremove&remove=${remove[0]}&opt=${remove[1]}`);
                    }
                    
                }else{
                    location.assign(`item.php?type=like&like=${($(this).parentsUntil(".unit_item")).find("h5.card-title").text()}`);
                }
                
                // console.log(($(this).parentsUntil(".unit_item")).find("h5.card-title").text());
            }
        });
    });
    //會員資料修改
    $(".correctBtn").click(function(){
        $(this).hide();
        $(".correct").show();
        const set=Array.from(document.getElementsByClassName("form-control-plaintext"));
        set.forEach(function(item,index,array){
            $(item).attr("readonly",false);
        });
        $("#name").focus();
        document.getElementById("name").scrollIntoView( { block:"center", inline:"nearest", behavior:"smooth" },10);
    });
    //取消修改
    $(".cancelBtn").click(function(){
        window.setTimeout(function(){
            $(".correct").hide();
            $(".correctBtn").show();
            const set=Array.from(document.getElementsByClassName("form-control-plaintext"));
            set.forEach(function(item,index,array){
                $(item).attr("readonly",trec);
            });
        },250);
        
    });
    $(".correct>.me-2").click(function(){
        Swal.fire({
            title: "修改成功!",
            icon: "success",
            timer:1800,
            showConfirmButton:false,
        });
        const set=Array.from(document.getElementsByClassName("form-control-plaintext"));
        set.forEach(function(item,index,array){
            $(item).attr("readonly",true);
        });
        $(".correct").hide();
        $(".correctBtn").show();

    });
    //註冊&登入切換控制
    $("#loginBtn").click(function(){
        if($("#registerBtn").hasClass("active")){
            $("#registerBtn").removeClass("active");
            $("#loginBtn").addClass("active");
            $("#register").toggle();
            $("#login").toggle();
        }else{
        }
    });
    $("#registerBtn").click(function(){
        if($("#loginBtn").hasClass("active")){
            $("#loginBtn").removeClass("active");
            $("#registerBtn").addClass("active");
            $("#register").toggle();
            $("#login").toggle();
        }else{
        }
    });
    //註冊資料驗證
    jQuery.validator.addMethod("phone", function(value, element) {  
        var length = value.length;  
        var mobile = /(^(09)(\d{8}))|/  
        return this.optional(element) || (length == 10 && mobile.test(value));  
    }, "格式錯誤，請輸入正確的手機號碼");  
    $("#register").validate({
        submitHandler:function(){
            Swal.fire({
                title: `我們會獻上最好的服務<br>感謝您的註冊!`,
                icon: "success",
                timer:1800,
                showConfirmButton:false,
            }),
            form.submit();  // 等 Swal 執行完再送出
            

        },
        invalidHandler:function(){
            Swal.fire({
                title: `帳號註冊失敗，<br>請確實填寫正確資料`,
                icon: "error",
                timer:2200,
                showConfirmButton:false,
            });
        },
        errorPlacement: function (error, element) {
            if (element.attr("id") === "law") {
                error.insertAfter($("label[for=\"law\"]")); 
            } else {
                error.insertAfter(element);
            }
        },
        rules:{
            name:{
                required:true,
            },
            birthday:{
                date:true,
            },
            phone:{
                phone:true,
                required:true,
            },
            mail:{
                email:true,
            },
            address:{

            },
            pwdR:{
                required:true,
                maxlength:15,
                minlength:8
            },
            pwdCheck:{
                required:true,
                equalTo:"#pwdR",
                maxlength:15,
                minlength:8
            },
            law:{
                required:true
            }
        },
        messages:{
            name:{
                required:"姓名欄位為必填",
            },
            birthday:{
                date:"請輸入正確的日期格式: 年/月/日",
            },
            phone:{
                required:"電話號碼欄位為必填",
            },
            mail:{
                email:"請輸入正確的電子郵件格式",
            },
            address:{

            },
            pwdR:{
                required:"密碼欄位為必填",
                maxlength:"密碼長度過長，請不要大於15個字元",
                minlength:"密碼長度過短，請不要小於8個字元"
            },
            pwdCheck:{
                required:"",
                equalTo:"與密碼欄位不相符",
            },
            law:{
                required:"請確實閱讀條款保護你我權益",
            }
        }

    });
    $("#loginForm").validate({
        submitHandler:function(form){

            let cookieArr = document.cookie.split(";")??"";
            for(let i = 0; i < cookieArr.length; i++) {
                let cookiePair = cookieArr[i].split("=")??"";
                console.log(cookiePair[1])
                if (cookiePair[0].trim()=="try_time") {
                    tryTime=Number(cookiePair[1]);
                }
            };
            if(tryTime>=6){
                Swal.fire({
                    title: "帳號輸入錯誤次數過多，<br>請稍後再試",
                    icon: "error",
                    confirmButtonText:"確認🥲",
                });
            
            }else{
                form.submit();
                // Swal.fire({
                //     title: `登入成功!`,
                //     icon: "success",
                //     timer:1800,
                //     showConfirmButton:false,
                // }).then(()=>{tryTime=0; form.submit();});
            };            
            
        },
        invalidHandler:function(){
            Swal.fire({
                title: `請輸入正確的會員資料`,
                icon: "error",
                timer:2200,
                showConfirmButton:false,
            });
        },
        rules:{
            account:{
                required:true,
            },
            pwdL:{
                required:true,
            }
        },
        messages:{
            account:{
                required:"",
            },
            pwdL:{
                required:"",
            }
        }
    });
    //修改會員資料驗證(管理者)
    $("form[id^='member_edit']").each(function(){
        $(this).validate({
            rules:{
                membername:{
                    required:true,
                },
                bir:{
                    date:true,
                },
                phone:{
                    phone:true,
                    required:true,
                },
                mail:{
                    email:true,
                },
                pwd:{
                    required:true,
                    maxlength:15,
                    minlength:8
                },
            },
            messages:{
                membername:{
                    required:"資料須姓名欄位",
                },
                bir:{
                    date:"須為正確的日期格式: 年/月/日",
                },
                phone:{
                    required:"資料須電話號碼欄位",
                },
                mail:{
                    email:"須為正確的電子郵件格式",
                },
                address:{

                },
                pwd:{
                    required:"資料須密碼欄位",
                    maxlength:"密碼長度過長，請不要大於15個字元",
                    minlength:"密碼長度過短，請不要小於8個字元"
                }
            }
        })
    });
    // $(".checkEdit").click(function(){
    //     $(this).parents("form:first").submit();
    // });
    //忘記密碼
    $(".pwForget").click(function(){
        Swal.fire({
            title: "怎麼不連帳號一起忘記!!",
            icon: "error",
            confirmButtonText:"好的...🥲",
        });
    });
    //會員專區切換
    $(".member-save,.member-cart,.member-advice,.member-info").click(function(){
        if(!$(this).hasClass("check")){
            let set=(Array.from(document.getElementsByClassName("member-save"))).filter(function(item,index,array){
                    if(item.tagName==="BUTTON"){
                        return item;
                    }
                }).concat(
                (Array.from(document.getElementsByClassName("member-cart"))).filter(function(item,index,array){
                    if(item.tagName==="BUTTON"){
                        return item;
                    }
                })).concat(
                (Array.from(document.getElementsByClassName("member-advice"))).filter(function(item,index,array){
                    if(item.tagName==="BUTTON"){
                        return item;
                    }
                })).concat(
                (Array.from(document.getElementsByClassName("member-info"))).filter(function(item,index,array){
                    if(item.tagName==="BUTTON"){
                        return item;
                    }
                }));
            set=set.filter(function(item,index,array){
                if(item.classList.contains("check")){
                    return item;
                };
                
            });
            // 統一清除 check 樣式
            set.forEach(item => item.classList.remove("check"));

            // 篩選符合條件的項目
            set = set.filter(item => {
                return screen.availWidth < 992 ? item.classList.contains("0"):item.classList.contains("1");
            });

            // 再對保留下來的元素加回 .check
            set.forEach(item => item.classList.add("check"));
           
            $(this).addClass("check");
            checkItem=checkItem.concat(Array.from(set));
            checkItem[checkItem.length-1].classList.remove("check");
        }else{
        }
    });
    
    
});