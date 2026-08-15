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
    Swal.fire({
        title: "Error",
        text: "Operation failed. Please try again later.",
        icon: "error",
        showConfirmButton: false,
        timer: 2500
    });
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

//商品項頁面切換
export async function pageChange(target){
    const goal= target.closest("[data-action]").dataset.goal;
    console.log(goal);
    if(goal==null){
        console.log('jump');
    }else{
        const productSetTitle= document.getElementById("title").textContent;
        let type= '';
        let value= '';
        if(productSetTitle.includes('搜尋商品')){
            type= 'search';
            value= document.getElementById("search").value;
        }else if(productSetTitle.includes('相關商品')){
            type= 'relevant';
            value= document.getElementById("search").value;
        }else{
            type= 'class';
            value= productSetTitle;
        }
    

    // const btn= target.closest("[data-action]");
    // const now= Number(document.querySelector(".page-item.active .page-link").textContent);
    // if(now==null) return;
    // const productSetTitle= document.getElementById("title").textContent;
    // let typeName= '',value= '';
    // if(productSetTitle.include('搜尋商品')){
    //     typeName= 'search';
    //     value= document.getElementById("search").value;
    // }else if(productSetTitle.include('相關商品')){
    //     typeName= 'relevant';
    //     value= document.getElementById("search").value;
    // }{
    //     typeName= 'class';
    //     value= productSetTitle;
    // }
    // const container= document.querySelector("main .container");
    // const max= document.querySelector(".products nav").dataset.max;
    // let request;
    // let goal;
    // if(btn.hasAttribute("aria-label")){
    //     if(btn.getAttribute("aria-label")=="Previous"){
    //         if(now<2) return;
    //         goal= now-1;
    //         request= await fetch(`/myShop/index?request=productFilter&filter=page&now=${now}&action=previous&max=${max}`,{
    //             method: "POST",
    //             headers:{
    //                 "Content-Type": "application/json"
    //             },
    //             body: JSON.stringify({
    //                 type:typeName,
    //                 value:value
    //             })
    //         });
    //     }else if(btn.getAttribute("aria-label")=="Next"){
    //         if(document.querySelector(".page-item.active .page-link").classList.contains("last")) return;
    //         goal= now+1;
    //         request= await fetch(`/myShop/index?request=productFilter&filter=page&now=${now}&action=next&max=${max}`,{
    //             method: "POST",
    //             headers:{
    //                 "Content-Type": "application/json"
    //             },
    //             body: JSON.stringify({
    //                 type:typeName,
    //                 value:value
    //             })
    //         });
    //     }
    // }else{
    //     const specify= btn.textContent.replace(/\./g,"").trim();
    //     if(now==specify) return;
    //     goal= specify;
    // goal= 
        // const url= '/myShop/index'+location.search.replace(/page=\d.+?/,`page=${goal}`)+'&request=products';
        const request= await fetch(`/myShop/products?${type}=${value}&page=${goal}&request=products`,{
        // const request= await fetch(url,{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                type:'pageChange',
                // value:value
            })
        });
        
        if(request.ok){
            const url= (window.location.href).replace(/\/myShop(.+?)$/,`/myShop/products?${type}=${value}&page=${goal}`);
            // console.log(window.location.href);
            history.pushState(null,"",url);
            const response= await request.text();
            const container= document.querySelector("main .container .row");
            container.innerHTML= response;
            window.scrollTo(0,0);
            // container.innerHTML= 'response';
        }
    }
}