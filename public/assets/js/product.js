import * as Util from "./util.js";
import * as UI from "./ui.js";
import * as Cart from "./cart.js";

//更改視窗顯示
export function setOptionData(info,optPrice,optStock,nowQuantity){
    const q= (nowQuantity<optStock)?nowQuantity:optStock;
    const price= info.querySelector(".price");
    price.value= optPrice*q;
    price.textContent= (q!==0? Util.currency(optPrice*q):Util.currency(optPrice));

    const stock= info.querySelector(".stock");
    stock.value= optStock;
    stock.textContent= Util.stock(optStock);

    const quantity= info.querySelector(".quantity");
    quantity.value= q;
}

let saving= false;
//商品收藏鍵
export function saveItem(target){
    const heart= target.closest(".heart"); 
    if(!heart.matches(".saved")){
        heart.classList.add("active");
        if(document.body.id==="single_product"){
            heart.querySelector("svg").setAttribute("fill","#e26b7b");
            heart.classList.replace("active","saved");
        }else{
            setTimeout(()=>{
                heart.querySelector("svg").setAttribute("fill","#e26b7b");
                heart.classList.replace("active","saved");
            },600);
        }
        debounceSyncHeart( heart.closest("article").dataset.id ,"add");
    }else{
        heart.classList.remove("saved");
        heart.querySelector("svg").setAttribute("fill","#bababa");
        debounceSyncHeart( heart.closest("article").dataset.id ,"remove");
    }
}
//將收藏商品發送至後端並同步到COOKIE
export const debounceSyncHeart= Util.debounce(syncHeart,300); //300ms內最多更新一次
async function syncHeart(id,type){
    if(saving) return;
    saving= true;
    try{
        const request= await fetch("/myShop/index?request=save",{
            method: "PATCH",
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
        if(response.status==true){      
            saving= false; 
            return true;
        }else{
            throw new Error();
        }
    }catch(e){
        console.log(e.stack);
        UI.error(e.stack);
        saving= false;
    }
}


//商品數量增減
export function plusQuantity(target){
    console.log('plus!');
    const quantity= Number(target.closest(".itemQuantity").querySelector(".quantity").value);
    const priceAndQuantity= target.closest(".priceAndQuantity");
    const option= target.closest(".itemInfo").querySelector(".itemOption>button.active");
    setOptionData(priceAndQuantity,Number(option.dataset.price),Number(option.dataset.stock),quantity+1);
}
export function minusQuantity(target){
    const quantity= Number(target.closest(".itemQuantity").querySelector(".quantity").value);
    if(quantity>1){
        const priceAndQuantity= target.closest(".priceAndQuantity");
        const option= target.closest(".itemInfo").querySelector(".itemOption>button.active");
        setOptionData(priceAndQuantity,Number(option.dataset.price),Number(option.dataset.stock),quantity-1);
    }
}

//加入購物車鍵
export async function addCart(target){  
    //localStorage暫存並更新後端
    const itemInfo= target.closest('.itemInfo');
    const c= (!localStorage.getItem("cart"))? [] : JSON.parse(localStorage.getItem("cart"));
    
    if(document.body.id==='home' || document.body.id==='products'){
        const itemId= [itemInfo.id.match("itemCart(\\d+)")[1], itemInfo.querySelector("[data-action='itemChange'].active").dataset.id].toString();
        const quantity= itemInfo.querySelector(".quantity").value;
        // console.log(`save quantity: ${quantity}`);
        c.push({item:itemId, quantity:quantity});
    }else if(document.body.id==='single_product'){
        const itemId= [itemInfo.dataset.id, itemInfo.querySelector('.itemOption>button.active').dataset.id].toString();
        const quantity= itemInfo.querySelector(".priceAndQuantity>.itemQuantity>input").value;
        c.push({item:itemId, quantity:quantity});
    }
    localStorage.setItem("cart",JSON.stringify(c));
    Cart.debounceUpdateCart("saveCartA",false,true);
    
    // 進行購物車動畫
    const cartText= target.closest("[data-action='addCart']").querySelector(".cartText");
    const cartAnimation= target.closest("[data-action='addCart']").querySelector(".cartAnimation");

    if(document.body.id==='single_product') cartText.classList.toggle("d-flex",false);
    cartText.classList.toggle("hide",true);
    cartAnimation.classList.toggle("hide",false);
    await Util.delay(300);
    await UI.cartAnimation(cartAnimation);
    await Util.delay(500);
    if(document.body.id==='home' || document.body.id==='products') bootstrap.Modal.getOrCreateInstance(itemInfo).hide();
    await Util.delay(300);
    cartAnimation.classList.toggle("hide",true);
    cartText.classList.toggle("hide",false);
    if(document.body.id==='single_product') cartText.classList.toggle("d-flex",true);

    Swal.fire({
        title: "商品加入購物車!",
        icon: "success",
        showConfirmButton: false,
        timer: 1500
    });
}

//點擊商品縮圖照
export function imgChange(target){
    const btn= target.closest("button");
    //若點擊選項已被選
    if(btn.matches(".active"))return;
    //商品照切換
    btn.closest(".thumbnail").querySelector("button.active").classList.toggle("active",false);
    btn.classList.toggle("active",true);
    //選項名稱切換

    if(btn.dataset.optionid==null) return;
    const itemInfo= target.closest(".itemInfo");
    itemInfo.querySelector(".itemOption button.active").classList.toggle('active',false);
    const option= itemInfo.querySelector(`.itemOption button[data-id='${btn.dataset.optionid}']`);
    option.classList.toggle('active',true);

    const priceAndQuantity= itemInfo.querySelector(".priceAndQuantity");
    setOptionData(priceAndQuantity,Number(option.dataset.price),Number(option.dataset.stock),1);
}

//點擊商品切換鍵
export function itemChange(target){
    //若點擊選項已被選
    if(target.matches(".active"))return;
    //規格顯示切換
    target.closest(".itemOption").querySelector("button.active")?.classList.toggle("active",false);
    target.classList.toggle("active",true);
    //若有商品縮圖照切換
    target.closest(".itemInfo").querySelector(".thumbnail button.active")?.classList.toggle("active",false);
    target.closest(".itemInfo").querySelector(`.thumbnail button[data-optionid='${target.dataset.id}']`)?.classList.toggle("active",true);
    
    const priceAndQuantity= target.closest(".itemInfo").querySelector(".priceAndQuantity");
    setOptionData(priceAndQuantity,Number(target.dataset.price),Number(target.dataset.stock),1);
}


/*直接輸入商品數量*/
export function inputItemNum(target){
    console.log('input!');
    if(target.matches(".quantity")){
        const quantity= Number(target.value.replace(/[^\d]/g,""));
        console.log(`quantity= ${quantity}`);
        const optStock= Number(target.closest(".itemInfo").querySelector(".itemOption>button.active").dataset.stock);
        const unitPrice= Number(target.closest(".itemInfo").querySelector(".itemOption>button.active").dataset.price);

        const priceAndQuantity= target.closest(".itemInfo").querySelector(".priceAndQuantity");
        setOptionData(priceAndQuantity,unitPrice,optStock,quantity);
    }
}


export function closeItem(item){
    const option= item.querySelector(".itemOption>button:not(:disabled)");
    //商品照重置
    ( item.querySelectorAll(".carousel-item") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    const slide= Number(option.getAttribute('data-bs-slide-to'))+1;
    item.querySelector(`.carousel-item:nth-child(${slide})`).classList.toggle('active', true);
    //商品選項重置
    ( item.querySelectorAll("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    item.querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").classList.toggle('active', true);
    //商品數量、價格重置
    setOptionData(item.querySelector(".priceAndQuantity"),option.dataset.price,option.dataset.stock,1);
}

//商品項頁面切換
export async function pageChange(target){
    const goal= target.closest("[data-action]").dataset.goal;
    if(!goal || Number(goal)<1) return;
    const params= new URLSearchParams(window.location.search);
    if(goal==1){
        params.delete('page');
    }else{
        params.set('page',goal);
    }
    const searchParams= ( !(params.toString())?'':`?${params.toString()}` );
    const url= `${window.location.href.split('?')[0]}${searchParams}`;
    await UI.fetchAndUpdate(url,"main.container .row");
}
//商品排序
export async function sortProducts(target){
    const sort= target.closest("[data-action]").dataset.sortby;
    if(!sort) return;
    const params= new URLSearchParams(window.location.search);
    params.set('sortby',sort);
    params.delete('page');
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    await UI.fetchAndUpdate(url,"main.container .row");
}
//商品篩選
export async function filterProducts(target){
    // const filter= target.closest("[data-action]").dataset.filter;
    // if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    // switch(filter){
    //     case 'priceRange':
            const form= target.closest('form');
            const priceRange= new FormData(form);
            // if(priceRange.get('minPrice')=='' && priceRange.get('maxPrice')=='') return;
            if(priceRange.get('minPrice')!==''){
                params.set('minPrice',priceRange.get('minPrice'));
            }else{
                params.delete('minPrice');
            }
            if(priceRange.get('maxPrice')!==''){
                params.set('maxPrice',priceRange.get('maxPrice'));
            }else{
                params.delete('maxPrice');
            }
        //     form.reset();
        //     break;
        // default:
    // }
    params.delete('page');
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    await UI.fetchAndUpdate(url,"main.container .row");
}