import * as Util from "./util.js";
import * as UI from "./ui.js";
import * as Auth from "./auth.js"
import * as Router from "./router.js";
import * as Cart from "./cart.js";
import * as Product from "./product.js";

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
    if(document.body.id=="cart") Cart.buildCart();

    if(document.body.id=="member") Auth.checkStatus();
});


//modal關閉中事件: 若內部存在焦點則移除
document.addEventListener('hide.bs.modal', function (e) {
    e.target.querySelector("form")?.reset();
    UI.modalBlur(e.target);
});
//modal關閉後事件:商品modal重置
document.addEventListener('hidden.bs.modal', function (e) {
    const item= e.target.closest(".popItem");
    if(!item) return;
    Product.closeItem(item);
})


//點擊事件
document.addEventListener("click",async function(e){
    const target= e.target;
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
                    await Router.clickAction(action.dataset.action, target);
                }
            }catch{
            }finally{
                UI.removePageMask();
            }
        }
    }
});


//輸入事件
document.addEventListener("input",function(e){
    const target= e.target;
    //輸入商品數量
    if(target.matches(".quantity")){
        if(document.body.id=="cart"){
            Cart.inputItemNum(target);
        }else{
            Product.inputItemNum(target);
        }
    }
});


//監聽搜尋商品表單提交
document.getElementById("productsSearchPop")?.addEventListener("submit",function(e){
    e.preventDefault();
    if(document.forms.productsSearchPop.search.value.trim()!==""){
        const param= encodeURIComponent((document.forms.productsSearchPop.search.value).replace(/[\/ ]/g,""));
        window.location.href= `/myShop/products?search=${param}`;
    }
});
document.getElementById("productsSearch")?.addEventListener("submit",function(e){
    e.preventDefault();
    if(document.forms.productsSearch.search.value.trim()!==""){
        const param= encodeURIComponent((document.forms.productsSearch.search.value).replace(/[\/ ]/g,""));
        window.location.href= `/myShop/products?search=${param}`;
    }
});


//頁面離開事件

//若要離開購物車頁面/可將商品加入購物車頁面則保存內容
window.addEventListener("pagehide", ()=>{
    Cart.saveCart();
});



