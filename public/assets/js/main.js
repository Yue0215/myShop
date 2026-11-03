import * as Util from './util.js';
import * as UI from './ui.js';
import * as Auth from './auth.js'
import * as Router from './router.js';
import * as Cart from './cart.js';
import * as Product from './product.js';
import './bootstrapEvent.js';
import './formEvent.js';

const titleAnimation= document.querySelector(".titleAnimation");
const cartNum= document.getElementById("cartNum")?.querySelector("data");
const footer= document.querySelector("footer");

//頁面載入事件
document.addEventListener("DOMContentLoaded",()=>{
    //同步購物車商品數量
    // if(cartNum!=null){
    //     cartNum.value= (!localStorage.getItem("nowCart"))? 0 : JSON.parse(localStorage.getItem("nowCart")).length;
    //     cartNum.textContent= (!localStorage.getItem("nowCart"))? 0: JSON.parse(localStorage.getItem("nowCart")).length;
    // }

    //標題載入動畫
    if(titleAnimation!=null) UI.titleAnimation(titleAnimation);
    //若為購物車頁面則在前端建立購物車商品資料
    if(document.body.id=="cart"){
        Cart.buildCart();
    }else{
        localStorage.removeItem('cart');
    }

    if(document.body.id=="member") Auth.checkStatus();
});


//點擊事件
document.addEventListener("click",async function(e){
    const target= e.target;
    const relatedTarget= e.relatedTarget;
    console.log(target);
    if(target.closest("#navbar")!=null){
        //點擊元素在導覽列中
        Router.clickInNav(target);
    }else{
        if(document.querySelector("#navbar")!=null) UI.closeNavbar();
        //點擊元素具點擊變動事件
        const action= target.closest("[data-action]");
        if(action!=null){
            console.log(`event: ${action.dataset.action}`);
            try{
                UI.addPageMask();
                e.preventDefault();
                if(action.dataset.action!="stopDefault"){
                    await Router.clickAction(action.dataset.action, target, relatedTarget);
                }
            }catch{
            }finally{
                UI.removePageMask();
            }
        }
    }
});



//頁面離開事件

//若要離開購物車頁面/可將商品加入購物車頁面則保存內容
// window.addEventListener("pagehide", ()=>{
//     Cart.saveCart();
// });

