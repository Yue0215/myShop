import * as Util from "./util.js";
import * as UI from "./ui.js";
import * as Cart from "./cart.js";

const cartNum= document.getElementById("cartNum")?.querySelector("data");


// 監聽modal隱藏後事件(關閉購物車視窗後重置內容)
export function closeItem(item){
    //商品照重置
    ( item.querySelectorAll(".carousel-item") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    item.querySelector(".carousel-item").classList.toggle("active", true);
    //商品選項重置
    ( item.querySelectorAll("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    item.querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").classList.toggle("active", true);
    //商品數量、價格重置
    const quantity= item.querySelector(".quantity").value;
    const unitPrice= Number(item.querySelector(".price:not(.hide)").value)/quantity;
    item.querySelector(".price:not(.hide)").value= unitPrice;
    item.querySelector(".price:not(.hide)").textContent= Util.currency(unitPrice);
    item.querySelector(".quantity").value= 1;
}

//商品收藏鍵
export function saveItem(target){
    const heart= target.closest(".heart"); 
    if(!heart.matches(".saved")){
        heart.classList.add("active");
        setTimeout(()=>{
            heart.querySelector("svg").setAttribute("fill","#e26b7b");
            heart.classList.replace("active","saved");
        },600);
        const id= heart.closest("article").dataset.id;
        debounceSyncHeart( heart.closest("article").dataset.id ,"push");
    }else{
        heart.classList.remove("saved");
        heart.querySelector("svg").setAttribute("fill","#bababa");
        let saved= (!localStorage.getItem("savedItems")? [] : JSON.parse(localStorage.getItem("savedItems")));
        debounceSyncHeart( heart.closest("article").dataset.id ,"remove");
    }
}
//將收藏商品發送至後端並同步到COOKIE
const debounceSyncHeart= Util.debounce(syncHeart,300); //300ms內最多更新一次
async function syncHeart(id,type){
    try{
        const request= await fetch("/myShop/index?request=save",{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                type: type,
                savedItem: id
            })
        });
        if(!request.ok) throw new Error();
        // const response= await request.text();
        // console.log(response);
        const response= await request.json();
        if(response.state==true){       
            localStorage.removeItem("savedItems");     
            return true;
        }else{
            throw new Error();
        }
    }catch(e){
        console.log(e.stack);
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
    }
}

//加入購物車鍵
export async function addCart(target){  
    //localStorage暫存並更新後端
    const modal= target.closest(".itemInfo");
    const c= (!localStorage.getItem("cartItems"))? [] : JSON.parse(localStorage.getItem("cartItems"));
    const itemId= modal.id.match("itemCart(\\d+)")[1] + "," + modal.querySelector("[data-action='itemChange'].active").dataset.id;
    const quantity= modal.querySelector(".quantity").value;
    c.push({item:itemId, quantity:quantity});
    localStorage.setItem("cartItems",JSON.stringify(c));
    Cart.debounceUpdateCart("saveCartA",false,true);

    //進行購物車動畫
    const cartText= target.closest("[data-action='addCart']").querySelector(".cartText");
    const cartAnimation= target.closest("[data-action='addCart']").querySelector(".cartAnimation");

    cartText.classList.toggle("hide",true);
    cartAnimation.classList.toggle("hide",false);
    await Util.delay(300);
    await UI.cartAnimation(cartAnimation);
    await Util.delay(500);
    bootstrap.Modal.getOrCreateInstance(modal).hide();
    await Util.delay(300);
    cartText.classList.toggle("hide",false);
    cartAnimation.classList.toggle("hide",true);

    //更新目前購物車商品數
    const nowCart= ((!localStorage.getItem("nowCart"))? [] : JSON.parse(localStorage.getItem("nowCart")));
    if(nowCart.indexOf(itemId)==-1){
        nowCart.push(itemId);
    }
    cartNum.textContent= nowCart.length;
    cartNum.value= nowCart.length;
    localStorage.setItem("nowCart",JSON.stringify(nowCart)); 
}

//點擊商品切換鍵
export function itemChange(target){
    //若點擊選項已被選
    if(target.matches(".active"))return;
    //商品照切換
    target.closest(".itemOption").querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2'].active").classList.toggle("active",false);
    target.classList.toggle("active",true);
    //價格/數量切換
    const newOption= target.dataset.id;
    const priceAndQuantity= target.closest(".itemInfo").querySelector(".priceAndQuantity");
    const quantity= priceAndQuantity.querySelector(".quantity");
    ( priceAndQuantity.querySelectorAll(".price") ).forEach((p)=>{
        const id= p.dataset.id;
        if(id==newOption){
            p.classList.toggle("hide",false);
        }else{
            if(p.matches(".price:not(.hide)")){
                const q= Number(quantity.value);
                const price= Number(p.value);
                p.value= price/q;
                p.textContent= Util.currency(price/q);
            }
            p.classList.toggle("hide",true);
        }
    });
    quantity.value =1;
    quantity.setAttribute("value",1);
}


/*直接輸入商品數量*/
export function inputItemNum(target){
    if(target.matches(".quantity")){
        target.value= target.value.replace(/[^\d]/g,"");
        const qNew= Number(target.value);
        const qOld= Number(target.getAttribute("value"));
        if(qNew!=0){
            target.value= qNew;
            target.setAttribute("value",qNew);
            const unitPrice= Number(target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").value)/qOld;
            ( target.closest(".priceAndQuantity").querySelectorAll(".price:not(.hide)") ).forEach((i)=>{
                i.value= `${unitPrice*qNew}`;
                i.textContent= Util.currency(unitPrice*qNew);
            });
        }
    }
}