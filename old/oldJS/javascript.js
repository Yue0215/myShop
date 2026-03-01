// const titleAnimation= document.querySelector(".titleAnimation");
// const searchBtn= document.getElementById("searchBtn");
// const cart= document.getElementById("cartBtn");
// const checkOutBtn= document.getElementById("checkOut");
// const totalPrice= document.getElementById("totalPrice");
// const cartNum= document.getElementById("cartNum").querySelector("data");
// let lastTime,distance;

// //同步購物車商品數量
// cartNum.value= (!localStorage.getItem("nowCart"))? 0 : JSON.parse(localStorage.getItem("nowCart")).length;
// cartNum.textContent= (!localStorage.getItem("nowCart"))? 0: JSON.parse(localStorage.getItem("nowCart")).length;


// //通用延遲函式
// function delay(ms){
//     return new Promise((resolve)=>{
//         setTimeout(resolve,ms);
//     });
// }

// //通用防抖函式
// function debounce(func,delay){
//     let timer;
//     return (...args)=>{
//         clearTimeout(timer);
//         timer= setTimeout(()=>{func.apply(this,args)},delay);
//     }
// }

// //貨幣金額格式
// function currency(amount){
//     const formatter= new Intl.NumberFormat("zh-TW",{
//         style: "currency",
//         currency: "TWD",
//         currencyDisplay: "code",
//         maximumFractionDigits: 0
//     });
//     return formatter.format(amount);
// }

// //關閉導覽列
// function closeNavbar(){
//     if(document.getElementById("chooseList").matches(".show")) bootstrap.Collapse.getOrCreateInstance("#chooseList").hide();
// }
// //點擊加入購物車動畫
// function cartAnimation(cartIcon){
//     return new Promise((resolve)=>{
//         function cartShift(time){
//             if(!lastTime){
//                 lastTime= time; //第一幀不做動畫 設其為時間基準
//                 requestAnimationFrame(cartShift);
//                 return;
//             }
//             if(!distance)distance= -5.5;
//             distance+= (time-lastTime)*0.015; //移動速率:10rem/秒
//             lastTime= time;
//             cartIcon.style.transform= `translateX(${distance}rem)`;
//             if(distance>5){
//                 lastTime= 0;
//                 distance= -5.5;
//                 cartIcon.style.transform= `translateX(${distance}rem)`;
//                 resolve();
//             }else{
//                 requestAnimationFrame(cartShift);
//             }
//         }
//         requestAnimationFrame(cartShift);
//     });
// }
// //保存購物車內容:品名、選項、數量
// const debounceUpdateCart= debounce(goCart,300);
// function updateCart(oldItem,newItem){
//     if(!localStorage.getItem("cartItems")) return;
//     let cartItems= Array.from(JSON.parse(localStorage.getItem("cartItems")));
//     const index= cartItems.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity);
//     if(index==-1) return;
//     if(newItem.quantity==0){
//         cartItems.splice(index,1);
//     }else{
//         cartItems[cartItems.findIndex(i=> i.item==oldItem.item && i.quantity==oldItem.quantity)]= newItem;
//     }
//     localStorage.setItem("cartItems",JSON.stringify(cartItems));
//     debounceUpdateCart("saveCartW",false);
// }

// async function goCart(type,willRedirect){
//     try{
//         const request= await fetch("cart_process.php",{
//             method: "POST",
//             headers:{
//                 "Content-Type": "application/json"
//             },
//             body: JSON.stringify({
//                 type: type,
//                 updateTime: Date.now(),
//                 cartItems: localStorage.getItem("cartItems")||"[]"
//             })
//         });
//         if(!request.ok) throw new Error();
//         const response= await request.json();
//         if(response.state==true){
//             if(willRedirect){
//                 localStorage.removeItem("cartItems");
//                 window.location.href= "cart.php";
//             }
//             return true;
//         }else{
//             throw new Error();
//         }
//     }catch(e){
//         console.log(e.stack);
//     }
// }

// //標題載入動畫
// if(titleAnimation!=null){
//     window.addEventListener("load",()=>{
//         titleAnimation.classList.add("active");
//     });
// }

// //點擊搜尋鍵時將導覽列收起
// searchBtn.addEventListener("click",function(e){
//     closeNavbar();
// });

// // 監聽modal隱藏中事件
// document.addEventListener('hide.bs.modal', function (e) {
//     const modal = e.target;
//     // 若modal包含聚焦元素則失焦
//     if (document.activeElement && modal.contains(document.activeElement)) {
//         document.activeElement.blur();
//     }
// });

// // 監聽modal隱藏後事件(關閉購物車視窗後重置內容)
// document.addEventListener('hidden.bs.modal', function (e) {
//     console.log(e.target);
//     const item= e.target.closest(".popItem");
//     if(!item) return;
//     //商品照重置
//     item.querySelectorAll(".carousel-item").forEach((i)=>{
//         i.classList.toggle("active", false);
//     });
//     item.querySelector(".carousel-item").classList.toggle("active", true);
//     //商品選項重置
//     item.querySelectorAll("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").forEach((i)=>{
//         i.classList.toggle("active", false);
//     });
//     item.querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").classList.toggle("active", true);
//     //商品數量、價格重置
//     const quantity= item.querySelector(".quantity").value;
//     const unitPrice= Number(item.querySelector(".price:not(.hide)").value)/quantity;
//     item.querySelector(".price:not(.hide)").value= unitPrice;
//     item.querySelector(".price:not(.hide)").textContent= currency(unitPrice);
//     item.querySelector(".quantity").value= 1;
// });

// //點擊事件
// document.addEventListener("click",async function(e){
//     if(e.target.closest("[data-action]")!=null) console.log(`action: ${e.target.closest("[data-action]").dataset.action}`);
//     // e.preventDefault();
//     const target= e.target;
//     console.log(target);
//     console.log(`tag: ${target.tagName}`);
    
//     if(target.closest(".navbar")==null){
//         //點擊非導覽列內區域則關閉導覽列
//         closeNavbar();
//     }
//     //商品收藏鍵
//     function saveItem(){
//         e.preventDefault();
//         e.stopPropagation();
//     }
//     //商品數量增減
//     function plusQuantity(inCart){
//         const q= Number(target.closest(".itemQuantity").querySelector(".quantity").value);
//         const max= Number(target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").dataset.max);
//         if(max>=q+1){
//             target.closest(".itemQuantity").querySelector(".quantity").value= q+1;
//             target.closest(".itemQuantity").querySelector(".quantity").setAttribute("value",q+1);
//             const unitPrice= Number(target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").value)/q;
//             (target.closest(".priceAndQuantity").querySelectorAll(".price:not(.hide)")).forEach((i)=>{
//                 i.value= unitPrice*(q+1);
//                 i.textContent= currency(unitPrice*(q+1));
//             });
//             if(inCart){
//                 const item= `${target.closest(".cartItem").dataset.id},${target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").dataset.id}`;
//                 updateCart({item:item,quantity:`${q}`},{item:item,quantity:`${q+1}`});
//                 const tp= Number(totalPrice.value) + unitPrice;
//                 totalPrice.value= tp;
//                 totalPrice.textContent= `總金額 ${currency(tp)}`
//             }
//         }
//     }
//     function minusQuantity(inCart){
//         const q= Number(target.closest(".itemQuantity").querySelector(".quantity").value);
//         if(q>1){
//             target.closest(".itemQuantity").querySelector(".quantity").value= q-1;
//             target.closest(".itemQuantity").querySelector(".quantity").setAttribute("value",q-1);
//             const unitPrice= Number(target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").value)/q;
//             (target.closest(".priceAndQuantity").querySelectorAll(".price:not(.hide)")).forEach((i)=>{
//                 i.value= unitPrice*(q-1);
//                 i.textContent= currency(unitPrice*(q-1));
//             });
//             if(inCart){
//                 const item= `${target.closest(".cartItem").dataset.id},${target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").dataset.id}`;
//                 updateCart({item:item,quantity:`${q}`},{item:item,quantity:`${q-1}`});
//                 const tp= Number(totalPrice.value) - unitPrice;
//                 totalPrice.value= tp;
//                 totalPrice.textContent= `總金額 ${currency(tp)}`;
//             }
//         }
//     }
//     //加入購物車鍵
//     async function addCart(){  
//         //使用localStorage暫存
//         const c= (!localStorage.getItem("cartItems"))?[]:Array.from(JSON.parse(localStorage.getItem("cartItems")));
//         const itemId= target.closest(".popItem").querySelector(".carousel").getAttribute("id").match("itemCarousel(\\d+)_2")[1] + "," + target.closest(".popItem").querySelector(".itemChange .active").dataset.id;
//         const quantity= target.closest(".popItem").querySelector(".quantity").value;
//         c.push({item:itemId, quantity:quantity});
//         localStorage.setItem("cartItems",JSON.stringify(c));
//         const update= await goCart("saveCartA",false);
//         if(update) localStorage.removeItem("cartItems");

//         target.closest("[data-action='addCart']").querySelector("span:nth-child(2)").classList.toggle("hide",true);
//         target.closest("[data-action='addCart']").querySelector(".cartAnimation").classList.toggle("hide",false);
//         await delay(300);
//         await cartAnimation(target.closest("[data-action='addCart']").querySelector(".cartAnimation"));
//         await delay(500);
//         target.closest("[data-action='addCart']").querySelector("span:nth-child(2)").classList.toggle("hide",false);
//         target.closest("[data-action='addCart']").querySelector(".cartAnimation").classList.toggle("hide",true);
        
//         const nowCart= ((!localStorage.getItem("nowCart"))? [] : JSON.parse(localStorage.getItem("nowCart")));
//         if(nowCart.indexOf(itemId)==-1){
//             nowCart.push(itemId);
//         }
//         cartNum.textContent= nowCart.length;
//         cartNum.value= nowCart.length;
//         localStorage.setItem("nowCart",JSON.stringify(nowCart));
        
        
//     }
//     //點擊商品切換鍵
//     function itemChange(){
//         //點擊目前選項
//         if(target.classList.contains("active"))return;
//         //商品照切換
//         target.closest(".itemChange").querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2'].active").classList.toggle("active",false);
//         target.classList.toggle("active",true);
//         //價格/數量切換
//         let option= target.dataset.id;
//         const price= Array.from(target.closest(".itemChange").nextElementSibling.querySelectorAll(".price"));
//         price.forEach((p)=>{
//             const id= p.dataset.id;
//             if(id==option){
//                 p.classList.toggle("hide",false);
//             }else{
//                 p.classList.toggle("hide",true);
//                 const q= Number(p.closest(".priceAndQuantity").querySelector(".quantity").value);
//                 const t= Number(p.value);
//                 p.textContent= currency(t/q);
//                 p.closest(".priceAndQuantity").querySelector(".quantity").value =1;
//                 p.closest(".priceAndQuantity").querySelector(".quantity").setAttribute("value",1);
//             }
//         });
//     }
    
//     //更改購物車商品選項
//     function cartOptChange(){
//         if(target.classList.contains("dropdown-item") && !target.classList.contains("active")){
//             const oldItem= `${target.closest(".cartItem").dataset.id},${target.closest(".dropdown-menu").querySelector(".active").dataset.id}`;
//             const oldItemId= target.closest(".dropdown-menu").querySelector(".active").dataset.id;
//             const newItem= `${target.closest(".cartItem").dataset.id},${target.closest(".dropdown-item").dataset.id}`;
//             //切換顯示項目
//             target.closest(".dropdown-menu").querySelector(".active").classList.toggle("active",false);
//             target.classList.toggle("active",true);
//             let opt_name= target.closest(".dropdown-menu").querySelector(".active").textContent;
//             target.closest("[data-action]").querySelector("span").textContent= ((opt_name.length>11)?opt_name.slice(0,11)+"...":opt_name);
//             let option= target.dataset;
//             const cartItem= target.closest(".cartItem");
//             let oldPrice= newPrice= 0;
//             const quantity= Number(cartItem.querySelector(".quantity").value);
//             //商品照切換
//             (cartItem.querySelectorAll("img")).forEach((i)=>{
//                 if(i.dataset.id==option.img){
//                     i.classList.toggle("hide", false);
//                 }else{
//                     i.classList.toggle("hide", true);
//                 }
//             });
//             //價格切換
//             oldPrice= Number(cartItem.querySelector(".price:not(.hide)").value);
//             (cartItem.querySelectorAll(".price")).forEach((p)=>{
//                 if(p.dataset.id==option.id){
//                     p.classList.toggle("hide",false);
//                     newPrice= Number(p.value)*quantity;
//                     p.value= newPrice;
//                     p.textContent= currency(newPrice);
//                 }else{
//                     p.classList.toggle("hide",true);
//                     if(p.dataset.id==oldItemId){
//                         p.value= oldPrice/quantity;
//                         p.textContent= currency(oldPrice/quantity);
//                     }
//                 }
//             });
//             const tp= Number(totalPrice.value) - oldPrice + newPrice;
//             totalPrice.value= tp;
//             totalPrice.textContent= `總金額 ${currency(tp)}`;
//             updateCart({item:oldItem,quantity:`${quantity}`},{item:newItem,quantity:`${quantity}`});
//         }
//     }
//     //刪除商品
//     function delItem(){
//         const cartItem= target.closest(".cartItem");
//         if(!cartItem) return;
//         cartItem.classList.add("del");
//         const item= `${cartItem.dataset.id},${cartItem.querySelector(".price:not(.hide)").dataset.id}`;
//         const price= cartItem.querySelector(".price:not(.hide)").value;
//         const quantity= cartItem.querySelector(".quantity").value;
//         setTimeout(()=>{
//             cartItem.classList.add("hide");
//             cartItem.remove();
//         },1500);
//         updateCart({item:item,quantity:`${quantity}`},{item:item,quantity:"0"});
//         const nowCart= ((!localStorage.getItem("nowCart"))? [] : JSON.parse(localStorage.getItem("nowCart")));
//         const index= nowCart.indexOf(item);
//         if(index!=-1){
//             nowCart.splice(index,1);
//         }
//         cartNum.textContent= nowCart.length;
//         cartNum.value= nowCart.length;
//         localStorage.setItem("nowCart",JSON.stringify(nowCart));
//         const tp= Number(totalPrice.value) - price;
//         totalPrice.value= tp;
//         totalPrice.textContent= `總金額 ${(tp)}`;
//     }
    

//     if(target.closest("[data-action]")!=null){
//         // if(target.dataset.action=="delItem") delItem();
//         e.preventDefault();
//         const action= target.closest("[data-action]").dataset.action;
//         switch(action){
//             case "save":
//                 saveItem();
//                 break;
//             case "plus":
//                 if(target.closest(".cartItem")!=null){
//                     plusQuantity(true);
//                 }else{
//                     plusQuantity(false);
//                 }
//                 break;
//             case "minus":
//                 if(target.closest(".cartItem")!=null){
//                     minusQuantity(true);
//                 }else{
//                     minusQuantity(false);
//                 }
//                 break;
//             case "addCart":
//                 await addCart();
//                 break;
//             case "itemChange":
//                 if(target.tagName=="BUTTON"){
//                     itemChange();
//                 }
//                 break;
//             case "cartOptChange":
//                 cartOptChange();
//                 break;
//             case "delItem":
//                 delItem();
//                 break;
//             default:

//         }
//     }
//     if(target.closest(".cart")!=null || target.closest(".quantity")!=null || target.closest(".carousel-control-next")!=null){
//         //點擊 購物車鍵/商品數量輸入框/商品照切換鍵 取消跳轉
//         e.preventDefault();
//         e.stopPropagation();
//     }
// });
// /*點擊購物車圖示*/
// cart.addEventListener("click",async function(e){
//     if(decodeURI(window.location.pathname)!="/購物網站重建/cart.php"){
//         e.preventDefault();
//         goCart("saveCartA",true);
//     }else{
//         goCart("saveCartW",true);
//     }
// });
// /*若進入購物車頁面則統整購物車內容並保存*/
// document.addEventListener("DOMContentLoaded",()=>{
//     if(decodeURI(window.location.pathname)=="/購物網站重建/cart.php" && localStorage.getItem("cartItems")==null){
//         let cart= [];
//         (document.querySelectorAll(".cartItem")).forEach((i)=>{
//             const opt= (!(i.querySelector(".dropdown-item.active"))? (i.querySelector(".price").dataset.id) : (i.querySelector(".dropdown-item.active").dataset.id));
//             cart.push({item:`${i.dataset.id},${opt}`,quantity:`${i.querySelector(".quantity").value}`});
//         });
//         if(totalPrice!=null){
//             localStorage.setItem("cartItems",JSON.stringify(cart));
//         }
//     }
// })
// /*若要離開購物車頁面/可將商品加入購物車頁面則保存內容*/
// window.addEventListener("pagehide", function(e) {
//     if(decodeURI(window.location.pathname)=="/購物網站重建/cart.php"){
//         const cart= ((localStorage.getItem("cartItems")==null)?[]:localStorage.getItem("cartItems"));
//         const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
//         navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartW", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
//         localStorage.removeItem("cartItems");
//     }else if(decodeURI(window.location.pathname)=="/購物網站重建/index.php" || decodeURI(window.location.pathname)=="/購物網站重建/product_set.php"){
//         const cart= ((localStorage.getItem("cartItems")==null)?[]:localStorage.getItem("cartItems"));
//         const totalPrice= ((localStorage.getItem("totalPrice")==null)?0:localStorage.getItem("totalPrice"));
//         navigator.sendBeacon("cart_process.php",JSON.stringify({"type":"saveCartA", "updateTime":Date.now(), "cartItems":cart, "totalPrice":totalPrice}));
//         localStorage.removeItem("cartItems");
//     }
// });
// /*直接輸入商品數量*/
// document.addEventListener("input",function(e){
//     if(e.target.classList.contains("quantity")){
//         e.target.value= e.target.value.replace(/[^\d]/g,"");
//         const inCart= ((e.target.closest(".cartItem")!=null)? true:false);
//         const qNew= Number(e.target.value);
//         const qOld= Number(e.target.getAttribute("value"));
//         if(qNew!=0){
//             e.target.value= qNew;
//             e.target.setAttribute("value",qNew);
//             const unitPrice= Number(e.target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").value)/qOld;
//             (e.target.closest(".priceAndQuantity").querySelectorAll(".price:not(.hide)")).forEach((i)=>{
//                 i.value= `${unitPrice*qNew}`;
//                 i.textContent= currency(unitPrice*qNew);
//             });
//             if(inCart){
//                 const item= `${e.target.closest(".cartItem").dataset.id},${e.target.closest(".priceAndQuantity").querySelector(".price:not(.hide)").dataset.id}`;
//                 updateCart({item:item,quantity:`${qOld}`},{item:item,quantity:`${qNew}`});
//                 const tp= Number(totalPrice.value)- unitPrice*qOld + unitPrice*qNew;
//                 totalPrice.value= tp;
//                 totalPrice.textContent= `總金額 ${currency(tp)}`;
//             }
//         }
//     }
// });