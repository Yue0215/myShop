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
export function error(content){
    // console.log(`content= ${content}`);

    document.querySelector("#errorToast .toast-body").textContent= content??'Something wrong. Please check error log.';
    if(document.getElementById("errorToast").closest('div.position-fixed').matches('.hide')) bootstrap.Toast.getOrCreateInstance(document.getElementById("errorToast")).show();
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

//商品篩選/排序
async function fetchAndSelect(url){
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
            document.querySelector("main.container .row").innerHTML= newHTML.querySelector("main.container .row").innerHTML;
            window.scrollTo(0,0);
            history.pushState(null,"",url);
        }
    }catch(e){
        console.log(e.stack);
        error();
    }
    
}
//商品項頁面切換
export async function pageChange(target){
    const goal= target.closest("[data-action]").dataset.goal;
    if(!goal || Number(goal)<1) return;
    const params= new URLSearchParams(window.location.search);
    if(goal==1){
        params.delete('page');
    }else{
        params.set('page',goal);
    }
    const searchParams= ( !(params.toString())?'':`?${params.toString()}` );
    const url= `${window.location.href.split('?')[0]}${searchParams}`;
    await fetchAndSelect(url);
}
//商品排序
export async function sortProducts(target){
    const sort= target.closest("[data-action]").dataset.sort;
    if(!sort) return;
    const params= new URLSearchParams(window.location.search);
    params.set('sort',sort);
    params.delete('page');
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    await fetchAndSelect(url);
    
}
//商品篩選
export async function filterProducts(target){
    const filter= target.closest("[data-action]").dataset.filter;
    if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    switch(filter){
        case 'priceRange':
            const form= target.closest('form');
            const priceRange= new FormData(form);
            if(priceRange.get('minPrice')=='' && priceRange.get('maxPrice')=='') return;
            if(priceRange.get('minPrice')!=='') params.set('min',priceRange.get('minPrice'));
            if(priceRange.get('maxPrice')!=='') params.set('max',priceRange.get('maxPrice'));
            form.reset();
            break;
        default:
    }
    params.delete('page');
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    await fetchAndSelect(url);
}