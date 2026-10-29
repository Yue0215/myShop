import * as Util from './util.js';
import * as UI from './ui.js';
import * as Auth from './auth.js'
import * as Router from './router.js';
import * as Cart from './cart.js';
import * as Product from './product.js';
import './bootstrapEvent.js';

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

//系統管理照片上傳
document.getElementById('newsInfoDetail')?.addEventListener('change',function(e){
    this.querySelector('button[data-action="confirmEditNews"]').disabled= false;
    // console.log(e.target);
    e.target.classList.add('border','border-warning');
    if(e.target.tagName!=='INPUT' || e.target.getAttribute('type')!=='file') return;
    const file= e.target.files[0];
    if(file.type!=='image/jpeg' && file.type!=='image/png'){
        e.target.value= '';
        this.querySelector('.unitImg~.inputField .prompt').textContent= '請上傳合法檔案';
        return;
    }
    const url= URL.createObjectURL(file);
    const img= e.target.closest('form').querySelector('img');
    if(img.getAttribute('src')) URL.revokeObjectURL(img.getAttribute('src'));
    img.setAttribute('src',url);
});

//頁面離開事件

//若要離開購物車頁面/可將商品加入購物車頁面則保存內容
// window.addEventListener("pagehide", ()=>{
//     Cart.saveCart();
// });

