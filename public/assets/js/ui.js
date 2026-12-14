//標題載入動畫
export function titleAnimation(title){
    title.classList.add("active");
}

//關閉modal時將內部元素失焦
export function modalBlur(target){
    if (document.activeElement && target.contains(document.activeElement)) {
        document.activeElement.blur();
    }
}

//關閉導覽列
export function closeNavbar(){
    if(document.getElementById("chooseList").matches(".show")) bootstrap.Collapse.getOrCreateInstance("#chooseList").hide();
}

//開啟/關閉頁面遮罩
export function addPageMask(){
    const mask= document.getElementById("pageMask");
    if(mask===null) return;
    mask.classList.toggle("hide",false);
    mask.style.cursor= "none";
}
export function removePageMask(){
    const mask= document.getElementById("pageMask");
    if(mask===null) return;
    mask.classList.toggle("hide",true);
    mask.style.cursor= "default";
}

//錯誤提示
export function error(){
    if(document.querySelector(".modal.show")) bootstrap.Modal.getOrCreateInstance(document.querySelector(".modal.show")).hide();
    document.querySelector("#errorToast .toast-body").textContent= '系統暫時無法處理，請稍後再試';
    document.querySelector("#errorToast small").textContent= new Date().toLocaleString('sv-SE');
    if(!document.querySelector('#errorToast .toast').matches('.show')) bootstrap.Toast.getOrCreateInstance(document.querySelector('#errorToast .toast')).show();
}

//購物車動畫
export function cartAnimation(cartIcon){
    let lastTime,distance;
    return new Promise((resolve)=>{
        function cartShift(time){
            if(!lastTime){
                lastTime= time; //第一幀不做動畫 設其為時間基準
                requestAnimationFrame(cartShift);
                return;
            }
            if(!distance)distance= -7;
            distance+= (time-lastTime)*0.02; //移動速率:20rem/秒
            lastTime= time;
            cartIcon.style.transform= `translateX(${distance}rem)`;
            if(distance>5.5){
                lastTime= 0;
                distance= -7;
                cartIcon.style.transform= `translateX(${distance}rem)`;
                resolve();
            }else{
                requestAnimationFrame(cartShift);
            }
        }
        requestAnimationFrame(cartShift);
    });
}

//清空搜尋
export function searchReset(target){
    target.closest('form').querySelectorAll('input').forEach((i)=>{
        i.value= '';
    })
}

//替換頁面內容(篩選/排序)
export async function fetchAndUpdate(url,position){
    console.log(`url= ${url}, position= ${position}`);
    if(typeof url!=='string') return;
    try{
        const request= await fetch(url);
        if(request.status===404){
            window.location.href= 'http://localhost/myShop/404';
            return;
        }
        if(request.ok){
            const response= await request.text();
            
            const newHTML= new DOMParser().parseFromString(response,'text/html');
            const c= newHTML.querySelector(position).innerHTML??'wrong';
            document.querySelector(position).innerHTML= c;
            window.scrollTo(0,0);
            history.pushState(null,"",url);
        }
    }catch(e){
        console.log(e.stack);
        error();
    }
    
}
