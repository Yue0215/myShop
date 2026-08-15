import * as Util from "./util.js";
import * as UI from "./ui.js";
import * as Cart from "./cart.js";


function setOptionData(info,optPrice,optStock,nowQuantity){
    console.log(`price= ${optPrice}, stock=${optStock}, now=${nowQuantity}`);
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

// 監聽modal隱藏後事件(關閉購物車視窗後重置內容)
export function closeItem(item){
    const option= item.querySelector(".itemOption>button:not(:disabled)");
    //商品照重置
    ( item.querySelectorAll(".carousel-item") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    const slide= Number(option.getAttribute('data-bs-slide-to'))+1;
    console.log(`slide ${slide}`);
    item.querySelector(`.carousel-item:nth-child(${slide})`).classList.toggle('active', true);
    //商品選項重置
    ( item.querySelectorAll("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']") ).forEach((i)=>{
        i.classList.toggle("active", false);
    });
    item.querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").classList.toggle('active', true);
    //商品數量、價格重置
    // const option= item.querySelector(".itemOption>button:not(:disabled)");
    setOptionData(item.querySelector(".priceAndQuantity"),option.dataset.price,option.dataset.stock,1)
    //重置目前規格
    // const quantity= item.querySelector(".quantity").value;
    // const unitPrice= Number(item.querySelector(".price:not(.hide)").value)/quantity;
    // item.querySelector(".price:not(.hide)").value= unitPrice;
    // item.querySelector(".price:not(.hide)").textContent= Util.currency(unitPrice);
    // item.querySelector(".quantity").value= 1;
    // //重置顯示
    // ( item.querySelectorAll(".price") ).forEach((i)=>{
    //     i.classList.toggle("hide", true);
    // });
    // item.querySelector(".price").value= price;
    // item.querySelector(".price").value= price;
    

    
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
        debounceSyncHeart( heart.closest("article").dataset.id ,"push");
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
        if(response.status==true){      
            saving= false; 
            return true;
        }else{
            throw new Error();
        }
    }catch(e){
        console.log(e.stack);
        UI.error();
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
    const c= (!localStorage.getItem("cartItems"))? [] : JSON.parse(localStorage.getItem("cartItems"));
    if(document.body.id==='home'){
        const itemId= itemInfo.id.match("itemCart(\\d+)")[1] + "," + itemInfo.querySelector("[data-action='itemChange'].active").dataset.id;
        const quantity= itemInfo.querySelector(".quantity").value;
        c.push({item:itemId, quantity:quantity});
    }else if(document.body.id==='single_product'){
        const itemId= itemInfo.dataset.id + "," + itemInfo.querySelector('.itemOption>button.active').dataset.id;
        const quantity= itemInfo.querySelector(".priceAndQuantity>.itemQuantity>input").value;
        c.push({item:itemId, quantity:quantity});
    }
    
    localStorage.setItem("cartItems",JSON.stringify(c));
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
    if(document.body.id==='home') bootstrap.Modal.getOrCreateInstance(itemInfo).hide();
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
    console.log(`option= ${btn.dataset.optionid}`);
    // let activeItem= false;
    // ( target.closest(".itemInfo").querySelectorAll(".itemOption [data-action='itemChange']") ).forEach((item)=>{
    //     if(item.getAttribute("data-bs-slide-to")==targetSlide && !activeItem){
    //         item.classList.toggle("active",true);
    //         activeItem= true;
    //     }else{
    //         item.classList.toggle("active",false);
    //     }
    // });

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
    if(target.matches(".quantity")){
        const quantity= Number(target.value.replace(/[^\d]/g,""));
        const optStock= Number(target.closest(".itemInfo").querySelector(".itemOption>button.active").dataset.stock);
        const unitPrice= Number(target.closest(".itemInfo").querySelector(".itemOption>button.active").dataset.price);

        const priceAndQuantity= target.closest(".itemInfo").querySelector(".priceAndQuantity");
        setOptionData(priceAndQuantity,unitPrice,optStock,quantity);
    }
}
/*商品排序*/
export async function sortProducts(target){
    const type= target.dataset.sortby;
    // const pageContent= document.getElementById("title").textContent.replace('搜尋商品: ','').replace('相關商品','');
    // const pageContent= location.search.replace('?','').split('&');
    // console.log(pageContent);
    // let typeName= '',value= '';
    // if(productSetTitle==='搜尋商品'){
    //     typeName= 'search';
    //     value= document.getElementById("search").value;
    // }else{
    //     typeName= 'class';
    //     value= productSetTitle;
    // }
    // const container= document.querySelector(".products .container .row");
    // if(!["time","priceLth","priceHtl"].includes(type)) return;
    const url= '/myShop/index'+location.search+'&request=products';
    // console.log(url);
    // const request= await fetch(`/myShop/index?request=productFilter&filter=${type}`,{
    const request= await fetch(url,{
        method: "POST",
        headers:{
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            type: 'sortBy'+type.charAt(0).toUpperCase()+type.slice(1)
        })
    });
    if(request.ok){
        const response= await request.text();
        document.querySelector(".products>.container>.row").innerHTML= response;
        history.pushState(null,"",'/myShop/index'+location.search+`&sort=${type}`);
        window.scrollTo(0,0);
    }
}

/*商品篩選鍵*/
// export async function filterProducts(target){
    // const type= target.dataset.filter;
    // const productSetTitle= document.getElementById("title").textContent;
    // let typeName= '',value= '';
    // if(productSetTitle==='搜尋商品'){
    //     typeName= 'search';
    //     value= document.getElementById("search").value;
    // }else{
    //     typeName= 'class';
    //     value= productSetTitle;
    // }
    // const container= document.querySelector(".products .container .row");
    // if(!["time","priceLth","priceHtl"].includes(type)) return;
    // const request= await fetch(`/myShop/index?request=productFilter&filter=${type}`,{
    //     method: "POST",
    //     headers:{
    //         "Content-Type": "application/json"
    //     },
    //     body: JSON.stringify({
    //         type:typeName,
    //         value:value
    //     })
    // });
    // if(request.ok){
    //     const response= await request.text();
    //     container.innerHTML= response;
    // }
// }