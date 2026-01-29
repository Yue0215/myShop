const titleAnimation= document.querySelector(".animation");
const searchBtn= document.getElementById("searchBtn");
let lastTime,distance;

//通用延遲函式
function delay(ms){
    return new Promise((resolve)=>{
        setTimeout(resolve,ms);
    });
}
//點擊加入購物車動畫
function cartAnimation(cartIcon){
    return new Promise((resolve)=>{
        function cartShift(time){
            if(!lastTime){
                lastTime= time; //第一幀不做動畫 設其為時間基準
                requestAnimationFrame(cartShift);
                return;
            }
            if(!distance)distance= -5.5;
            distance+= (time-lastTime)*0.01; //移動速率:10rem/秒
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

//標題載入動畫
if(titleAnimation!=null){
    window.addEventListener("load",()=>{
        titleAnimation.classList.add("active");
    });
}

//點擊搜尋鍵時將導覽列收起
searchBtn.addEventListener("click",function(e){
    e.target.classList.add("collapsed");
    e.target.setAttribute("aria-expanded","false");
    document.getElementById("chooseList").classList.remove("show");
});

//點擊事件
document.addEventListener("click",async function(e){
    // e.preventDefault();
    const target= e.target;
    console.log(target);
    console.log(`tag: ${target.tagName}`);
    //商品收藏鍵
    function saveItem(){
        e.preventDefault();
        e.stopPropagation();
    }
    //商品數量增減
    function plusQuantity(){
        const q= Number(target.closest("p").querySelector(".quantity").textContent);
        target.closest("p").querySelector(".quantity").textContent= q+1;
        target.closest("div").querySelector(".price:not(.hide)").textContent= `NT $${(target.closest("div").querySelector(".price:not(.hide)").textContent).match("\\d+")[0]/q*(q+1)}`;
    }
    function minusQuantity(){
        const q= Number(target.closest("p").querySelector(".quantity").textContent);
        if(q>1){
            target.closest("p").querySelector(".quantity").textContent= q-1;
            target.closest("div").querySelector(".price:not(.hide)").textContent= `NT $${(target.closest("div").querySelector(".price:not(.hide)").textContent).match("\\d+")[0]/q*(q-1)}`;
        }
    }
    //加入購物車鍵
    async function memberAddCart(){  
        if(target.closest("[data-action]").classList.contains("member")){
            e.preventDefault();
            e.stopPropagation();
            target.closest(".member").querySelector("span:nth-child(2)").classList.toggle("hide",true);
            target.closest(".member").querySelector(".cartAnimation").classList.toggle("hide",false);
            await delay(300);
            await cartAnimation(target.closest(".member").querySelector(".cartAnimation"));
            await delay(500);
            target.closest(".member").querySelector("span:nth-child(2)").classList.toggle("hide",false);
            target.closest(".member").querySelector(".cartAnimation").classList.toggle("hide",true);
        }  
    }
    //點擊商品切換鍵
    function itemChange(){
        //點擊目前選項
        if(target.classList.contains("active"))return;
        //商品照切換
        target.closest(".itemChange").querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2'].active").classList.toggle("active",false);
        target.classList.toggle("active",true);
        //價格切換
        let option= target.dataset.id;
        console.log(`option= ${option}`);
        const price= Array.from(target.closest(".itemChange").nextElementSibling.querySelectorAll(".price"));
        price.forEach((p)=>{
            const id= p.dataset.id;
            console.log(`id= ${id}`);
            if(id==option){
                p.classList.toggle("hide",false);
            }else{
                p.classList.toggle("hide",true);
            }
        });
        //數量切換
        target.closest(".itemChange").nextElementSibling.querySelector(".quantity").textContent= 1;
    }

    if(target.closest("[data-action]")!=null){
        const action= target.closest("[data-action]").dataset.action;
        switch(action){
            case "save":
                saveItem();
                break;
            case "plus":
                plusQuantity();
                break;
            case "minus":
                minusQuantity();
                break;
            case "addCart":
                await memberAddCart();
                break;
            case "itemChange":
                if(target.tagName=="BUTTON"){
                    itemChange();
                }
            default:

        }
    }else if(target.closest(".cart")!=null){
        //點擊購物車鍵取消跳轉
        e.preventDefault();
        e.stopPropagation();
    }else if(target.closest(".carousel-control-next")!=null){
        //點擊商品照切換鍵取消跳轉
        e.preventDefault();
        e.stopPropagation();
    }
})
