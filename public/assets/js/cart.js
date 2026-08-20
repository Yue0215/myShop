import * as Util from "./util.js";
import * as UI from "./ui.js";

const totalPrice= document.getElementById("totalPrice");
const cartNum= document.getElementById("cartNum")?.querySelector("data");


//調整總金額
function editTotalPrice(amount){
    totalPrice.value= amount;
    totalPrice.textContent= `總金額 ${Util.currency(amount)}`;
}


//將購物車資訊同步至後端
export const debounceUpdateCart= Util.debounce(syncCart,300); //300ms內最多更新一次
async function syncCart(type,willRedirect,clearStorage){
    try{
        const request= await fetch("/myShop/index?request=cart",{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                type: type,
                updateTime: Date.now(),
                cartItems: localStorage.getItem("cartItems")||"[]"
            })
        });
        if(!request.ok) throw new Error();
        const response= await request.json();
        // const response= await request.text();
        // console.log(response);
        if(response.status===true){
            if(type==='saveCartA'){
                console.log('type a');
                syncnowCart('a');
            }else if(type==='saveCartW'){
                console.log('type w');
                syncnowCart('w');
            }
            if(clearStorage){
                localStorage.removeItem("cartItems");
            }
            if(willRedirect){
                window.location.href= "/myShop/cart";
            }
            return true;
        }else{
            throw new Error();
        }
    }catch(e){
        console.log(e.stack);
        UI.error();
    }
}
//同步nowCart
function syncnowCart(type='a'){
    //更新目前購物車商品數
    const cartItems= ((!localStorage.getItem("cartItems"))? [] : JSON.parse(localStorage.getItem("cartItems")));
    let nowCart= ((!localStorage.getItem("nowCart"))? [] : JSON.parse(localStorage.getItem("nowCart")));
    if(type==='a'){
        cartItems.forEach((info)=>{
            if(nowCart.indexOf(info.item)===-1){
                nowCart.push(info.item);
            }
        });
    }else if(type==='w'){
        nowCart= cartItems.map((info)=>{return info.item});
    }
    cartNum.textContent= nowCart.length;
    cartNum.value= nowCart.length;
    localStorage.setItem("nowCart",JSON.stringify(nowCart)); 
}

//更新購物車指定商品資料
function updateCart(oldItem,newItem){
    if(!(localStorage.getItem("cartItems").trim())) return;
    let cartItems= JSON.parse(localStorage.getItem("cartItems"));
    
    const index= cartItems.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity);
    if(index==-1) return;
    if(newItem.quantity==0){
        cartItems.splice(index,1);
    }else{
        cartItems[cartItems.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity)]= newItem;
    }
    localStorage.setItem("cartItems",JSON.stringify(cartItems));
    debounceUpdateCart("saveCartW",false,false);
}


/*點擊購物車圖示*/
export function clickCart(){
    if(document.body.id=="cart"){
        debounceUpdateCart("saveCartW",false,false);
        UI.closeNavbar();
    }else{
        debounceUpdateCart("saveCartA",true,true);
    }
}


//商品數量增減
export function plusQuantity(target){
    const quantity= target.closest(".itemQuantity").querySelector(".quantity");
    const priceAndQuantity= target.closest(".priceAndQuantity");
    const q= Number(quantity.value);
    const max= Number(priceAndQuantity.querySelector(".price:not(.hide)").dataset.max);
    if(max>=q+1){
        quantity.value= q+1;
        quantity.setAttribute("value",q+1);
        const unitPrice= Number(priceAndQuantity.querySelector(".price:not(.hide)").value)/q;
        ( priceAndQuantity.querySelectorAll(".price:not(.hide)") ).forEach((i)=>{
            i.value= unitPrice*(q+1);
            i.textContent= Util.currency(unitPrice*(q+1));
        });
        
        const item= `${target.closest(".cartItem").dataset.id},${priceAndQuantity.querySelector(".price:not(.hide)").dataset.id}`;
        updateCart({item:item,quantity:`${q}`},{item:item,quantity:`${q+1}`});
        const tp= Number(totalPrice.value) + unitPrice;
        editTotalPrice(tp);
    }
}
export function minusQuantity(target){
    const quantity= target.closest(".itemQuantity").querySelector(".quantity");
    const priceAndQuantity= target.closest(".priceAndQuantity");
    const q= Number(quantity.value);
    if(q>1){
        quantity.value= q-1;
        quantity.setAttribute("value",q-1);
        const unitPrice= Number(priceAndQuantity.querySelector(".price:not(.hide)").value)/q;
        ( priceAndQuantity.querySelectorAll(".price:not(.hide)") ).forEach((i)=>{
            i.value= unitPrice*(q-1);
            i.textContent= Util.currency(unitPrice*(q-1));
        });
        
        const item= `${target.closest(".cartItem").dataset.id},${priceAndQuantity.querySelector(".price:not(.hide)").dataset.id}`;
        updateCart({item:item,quantity:`${q}`},{item:item,quantity:`${q-1}`});
        const tp= Number(totalPrice.value) - unitPrice;
        editTotalPrice(tp);
    }
}


//更改購物車商品選項
export function cartOptChange(target){
    if(!target.matches(".active")){
        const cartItem= target.closest(".cartItem");
        const pid= cartItem.dataset.id;
        const options= target.closest(".dropdown-menu");
        const oldItem= options.querySelector(".active").dataset.id;
        const optInfo= target.dataset;
        const quantity= Number(cartItem.querySelector(".quantity").value);
        

        //切換顯示項目
        ( options.querySelectorAll(".dropdown-item") ).forEach( (i)=>{i.classList.toggle("active",false)} );
        target.classList.toggle("active",true);
        cartItem.querySelector(".optName").textContent= options.querySelector(".active").textContent;

        //商品照切換
        (cartItem.querySelectorAll("img")).forEach((i)=>{
            if(i.dataset.id==optInfo.img){
                i.classList.toggle("hide", false);
            }else{
                i.classList.toggle("hide", true);
            }
        });

        //價格切換
        const oldPrice= Number(cartItem.querySelector(".price:not(.hide)").value);
        let newPrice= 0;
        (cartItem.querySelectorAll(".price")).forEach((p)=>{
            if(p.dataset.id==optInfo.id){
                p.classList.toggle("hide",false);
                newPrice= Number(p.value)*quantity;
                p.value= newPrice;
                p.textContent= Util.currency(newPrice);
            }else{
                p.classList.toggle("hide",true);
                if(p.dataset.id==oldItem){
                    p.value= oldPrice/quantity;
                    p.textContent= Util.currency(oldPrice/quantity);
                }
            }
        });
        const tp= Number(totalPrice.value) - oldPrice + newPrice;
        editTotalPrice(tp);
        updateCart({item:`${pid},${oldItem}`,quantity:`${quantity}`},{item:`${pid},${optInfo.id}`,quantity:`${quantity}`});
    }
}


//刪除商品
export async function delItem(target){
    const cartItem= target.closest(".cartItem");
    if(!cartItem) return;
    cartItem.style.clipPath = 'inset(0% 0% 0% 0%)'; //添加動畫初始狀態
    cartItem.offsetWidth; //強迫瀏覽器計算
    cartItem.classList.add("del");
    const item= `${cartItem.dataset.id},${cartItem.querySelector(".price:not(.hide)").dataset.id}`;
    const price= cartItem.querySelector(".price:not(.hide)").value;
    const quantity= cartItem.querySelector(".quantity").value;
    updateCart({item:item,quantity:`${quantity}`},{item:item,quantity:"0"});
    const tp= Number(totalPrice.value) - price;
    editTotalPrice(tp);
    setTimeout(()=>{
        cartItem.classList.add("hide");
        cartItem.remove();
        if(document.querySelectorAll('.cartItem').length==0){
            document.getElementById('checkOut').remove();
            const noCart= document.getElementById("noCart").content.cloneNode(true);
            document.querySelector(".content").innerHTML="";
            document.querySelector(".content").appendChild(noCart);
        }
    },1150);
    
}


/*直接輸入商品數量*/
export function inputItemNum(target){
    target.value= target.value.replace(/[^\d]/g,"");
    const qNew= Number(target.value);
    const qOld= Number(target.getAttribute("value"));
    const priceAndQuantity= target.closest(".priceAndQuantity");
    if(qNew!=0){
        target.value= qNew;
        target.setAttribute("value",qNew);
        const unitPrice= Number(priceAndQuantity.querySelector(".price:not(.hide)").value)/qOld;
        const newPrice= unitPrice*qNew;
        ( priceAndQuantity.querySelectorAll(".price:not(.hide)") ).forEach((i)=>{
            i.value= `${newPrice}`;
            i.textContent= Util.currency(newPrice);
        });
        
        const item= `${target.closest(".cartItem").dataset.id},${priceAndQuantity.querySelector(".price:not(.hide)").dataset.id}`;
        updateCart({item:item,quantity:`${qOld}`},{item:item,quantity:`${qNew}`});
        const tp= Number(totalPrice.value)- unitPrice*qOld + newPrice;
        editTotalPrice(tp);
    }
}


/*若進入購物車頁面則統整購物車內容並保存*/
export function buildCart(){
    let cart= [];
    ( document.querySelectorAll(".cartItem") ).forEach((i)=>{
        const opt= (!(i.querySelector(".dropdown-item.active"))? (i.querySelector(".price").dataset.id) : (i.querySelector(".dropdown-item.active").dataset.id));
        cart.push({item:`${i.dataset.id},${opt}`,quantity:`${i.querySelector(".quantity").value}`});
    });
    localStorage.setItem("cartItems",JSON.stringify(cart));
}


/*若要離開購物車頁面/可將商品加入購物車頁面則保存內容*/
export function saveCart(){
    if(document.body.id=="cart"){
        const cart= ((localStorage.getItem("cartItems")==null)?[]:localStorage.getItem("cartItems"));
        const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
        navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartW", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
        localStorage.removeItem("cartItems");
    }else if(document.body.id=="home" || document.body.id=="product_set"){
        const cart= ((localStorage.getItem("cartItems")==null)?[]:localStorage.getItem("cartItems"));
        const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
        navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartA", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
        localStorage.removeItem("cartItems");
    }
}