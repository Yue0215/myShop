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
    mask.classList.toggle("hide",false);
    mask.style.cursor= "none";
}
export function removePageMask(){
    const mask= document.getElementById("pageMask");
    mask.classList.toggle("hide",true);
    mask.style.cursor= "default";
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
            if(!distance)distance= -5.5;
            distance+= (time-lastTime)*0.02; //移動速率:20rem/秒
            lastTime= time;
            cartIcon.style.transform= `translateX(${distance}rem)`;
            if(distance>5){
                lastTime= 0;
                distance= -5.5;
                cartIcon.style.transform= `translateX(${distance}rem)`;
                resolve();
            }else{
                requestAnimationFrame(cartShift);
            }
        }
        requestAnimationFrame(cartShift);
    });
}