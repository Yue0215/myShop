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
                cartItems: localStorage.getItem("cart")||"[]"
            })
        });
        if(!request.ok) throw new Error();
        const response= await request.json();
        // const response= await request.text();
        // console.log(response);
        if(response.status===true){
            if(type==='saveCartA'){
                syncnowCart('a');
            }else if(type==='saveCartW'){
                syncnowCart('w');
            }
            if(clearStorage){
                localStorage.removeItem("cart");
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
        UI.error(e.stack);
    }
}
//同步nowCart
function syncnowCart(type='a'){
    //更新目前購物車商品數
    const cartItems= ((!localStorage.getItem("cart"))? [] : JSON.parse(localStorage.getItem("cart")));
    let nowCart= ((!localStorage.getItem("nowCart"))? [] : JSON.parse(localStorage.getItem("nowCart")));
    console.log(`nowCart= ${localStorage.getItem("nowCart")}`);
    if(type==='a' && cartItems.length>0){
        cartItems.forEach((info)=>{
            // console.log(`info= ${info}`);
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
function updateCartStorage(oldItem,newItem){
    if(!(localStorage.getItem("cart")?.trim())) return;
    let cart= JSON.parse(localStorage.getItem("cart"));
    console.log(`oldItem= ${JSON.stringify(oldItem)}`);
    console.log('update!');
    const index= cart.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity);
    if(index==-1) return;
    if(newItem.quantity==0){
        cart.splice(index,1);
    }else{
        cart[cart.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity)]= newItem;
    }
    localStorage.setItem("cart",JSON.stringify(cart));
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
    const cartItem= target.closest(".cartItem");
    const quantity= cartItem.querySelector(".quantity");
    const q= Number(quantity.value);
    const option= cartItem.querySelector(".optName.active");
    const max= Number(option.dataset.max);

    if(max>=q+1){
        quantity.value= q+1;
        const unitPrice= Number(option.dataset.price);
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.value= unitPrice*(q+1); });
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.textContent= Util.currency(unitPrice*(q+1)); });
        
        const item= `${target.closest(".cartItem").dataset.id},${option.dataset.id}`;
        updateCartStorage({item:item,quantity:`${q}`},{item:item,quantity:`${q+1}`});
        const tp= Number(totalPrice.value) + unitPrice;
        editTotalPrice(tp);
    }
}
export function minusQuantity(target){
    const cartItem= target.closest(".cartItem");
    const quantity= target.closest(".itemQuantity").querySelector(".quantity");
    const q= Number(quantity.value);
    const option= cartItem.querySelector(".optName.active");
    if(q>1){
        console.log('fdsvreefd');
        quantity.value= q-1;
        const unitPrice= Number(option.dataset.price);
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.value= unitPrice*(q-1); });
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.textContent= Util.currency(unitPrice*(q-1)); });

        const item= `${target.closest(".cartItem").dataset.id},${option.dataset.id}`;
        updateCartStorage({item:item,quantity:`${q}`},{item:item,quantity:`${q-1}`});
        const tp= Number(totalPrice.value) - unitPrice;
        editTotalPrice(tp);
    }
}

/*直接輸入商品數量*/
export function inputItemNum(target){
    target.value= target.value.replace(/[^\d]/g,"");
    const qNew= Number(target.value);
    const cartItem= target.closest(".cartItem");
    const priceOld= Number(cartItem.querySelector(".price").value);
    const option= cartItem.querySelector(".optName.active");
    if(qNew!=0){
        target.value= qNew;
        const unitPrice= Number(option.dataset.price);
        const newPrice= unitPrice*qNew;
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.value= `${newPrice}`; });
        cartItem.querySelectorAll(".price").forEach((i)=>{ i.textContent= Util.currency(newPrice); });
        
        const tp= Number(totalPrice.value)- priceOld + newPrice;
        editTotalPrice(tp);

        const item= `${cartItem.dataset.id},${option.dataset.id}`;
        updateCartStorage({item:item,quantity:`${priceOld/unitPrice}`},{item:item,quantity:`${qNew}`});
        
    }
}

//更改購物車商品選項
export function cartOptChange(target){
    if(target.matches(".active")) return;
    const cartItem= target.closest(".cartItem");
    const option= cartItem.querySelector(".optName.active");
    const newOpt= target.closest(".dropdown-item").dataset.id;
    const quantity= cartItem.querySelector(".quantity");
    const q= Number(quantity.value);
    
    //切換顯示項目
    const oldOpt= option.dataset.id;
    option.classList.toggle("active",false);
    target.classList.toggle("active",true);
    cartItem.querySelector(".dropdown-toggle>span").textContent= target.closest(".dropdown-item").textContent;

    //商品照切換
    (cartItem.querySelector("img:not(.hide)")).classList.toggle("hide", true);
    cartItem.querySelector(`img[data-id='${newOpt}']`).classList.toggle("hide", false);

    //價格切換
    const oldPrice= Number(cartItem.querySelector(".price").value);
    const newPrice= Number(target.dataset.price);
    cartItem.querySelectorAll(".price").forEach((i)=>{ i.value= newPrice; });
    cartItem.querySelectorAll(".price").forEach((i)=>{ i.textContent= Util.currency(newPrice); });
    
    quantity.value= 1;
    
    const tp= Number(totalPrice.value) - oldPrice + newPrice;
    editTotalPrice(tp);
    updateCartStorage({item:`${cartItem.dataset.id},${oldOpt}`,quantity:`${q}`},{item:`${cartItem.dataset.id},${newOpt}`,quantity:`${1}`});
    
}


//刪除商品
export async function removeItem(target){
    const cartItem= target.closest(".cartItem");
    const option= cartItem.querySelector(".optName.active");
    if(!cartItem) return;
    cartItem.style.clipPath = 'inset(0% 0% 0% 0%)'; //添加動畫初始狀態
    cartItem.offsetWidth; //強迫瀏覽器計算
    cartItem.classList.add("remove");
    
    const price= Number(cartItem.querySelector(".price").value);
    const quantity= cartItem.querySelector(".quantity").value;
    const tp= Number(totalPrice.value) - price;
    editTotalPrice(tp);
    const item= `${cartItem.dataset.id},${option.dataset.id}`;
    updateCartStorage({item:item,quantity:`${quantity}`},{item:item,quantity:"0"});
    
    setTimeout(()=>{
        cartItem.classList.add("hide");
        cartItem.remove();
        //若購物車無商品
        if(document.querySelectorAll('.cartItem').length==0){
            document.getElementById('checkOut').remove();
            const noCart= document.getElementById("noCart").content.cloneNode(true);
            document.querySelector(".content").innerHTML="";
            document.querySelector(".content").appendChild(noCart);
        }
    },1150);
}



/*若進入購物車頁面則統整購物車內容並保存*/
export function buildCart(){
    let cart= [];
    ( document.querySelectorAll(".cartItem") ).forEach((i)=>{
        const opt= i.querySelector(".optName.active").dataset.id;
        cart.push({item:`${i.dataset.id},${opt}`,quantity:`${i.querySelector(".quantity").value}`});
    });
    localStorage.setItem("cart",JSON.stringify(cart));
}


/*若要離開購物車頁面/可將商品加入購物車頁面則保存內容*/
// export function saveCart(){
//     if(document.body.id=="cart"){
//         const cart= ((localStorage.getItem("cart")==null)?[]:localStorage.getItem("cart"));
//         const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
//         navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartW", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
//         localStorage.removeItem("cart");
//     }else if(document.body.id=="home" || document.body.id=="product_set"){
//         const cart= ((localStorage.getItem("cart")==null)?[]:localStorage.getItem("cart"));
//         const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
//         navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartA", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
//         localStorage.removeItem("cart");
//     }
// }