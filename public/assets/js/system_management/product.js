import * as Shared from "./shared.js";
import * as Auth from "../auth.js";
import * as UI from "../ui.js";

let originalProductImgs= [];
let originalOptionImgs= [];

//商品相關操作
//商品篩選
export async function filterProducts(target){
    // const filter= target.closest("[data-action]").dataset.filter;
    // if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    switch(filter){
        case 'priceRange':
            const form= target.closest('form');
            const priceRange= new FormData(form);
            if(priceRange.get('minPrice')=='' && priceRange.get('maxPrice')=='') return;
            if(priceRange.get('minPrice')!=='') params.set('minPrice',priceRange.get('minPrice'));
            if(priceRange.get('maxPrice')!=='') params.set('maxPrice',priceRange.get('maxPrice'));
            form.reset();
            break;
        default:
    }
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    await UI.fetchAndUpdate(url,".content");
}


// export function editInfo(info){
//     originImgs= Array.from(info.querySelectorAll('img')).map(img=>img.src);
//     console.log(originImgs);
//     Shared.toggleInfoView(info,true);
// }

export function editProductInfo(info){
    originalProductImgs= Array.from(info.querySelectorAll('img'),img=>img.src);
    Shared.toggleInfoView(info,true);
    //規格按鈕禁止點擊
    info.querySelector('[data-bs-target="#productOptionsInfoDetail"]').disabled= true;
    //搜尋關鍵字欄位
    ( info.querySelectorAll('button[data-action="delSearchWord"]') ).forEach((i)=>{
        console.log(i);       
        i.closest('div').classList.add('mx-2');
        i.classList.remove('hide'); 
    });
}
export function cancleEditProduct(info){
    info.reset();
    Shared.toggleInfoView(info,false);
    info.querySelector('[data-bs-target="#productOptionsInfoDetail"]').disabled= false;
    //搜尋關鍵字欄位
    ( info.querySelectorAll('button[data-action="delSearchWord"]') ).forEach((i)=>{
        console.log(i);       
        i.closest('div').classList.remove('mx-2');
        i.classList.add('hide'); 
    });
    //商品照復原
}

//規格
//編輯商品規格資訊
export function editOptionInfo(optionInfo){
    originalOptionImgs= Array.from(optionInfo.querySelectorAll('img'),img=>img.src);
    Shared.toggleInfoView(optionInfo,true);
}
export function cancleEditOption(optionInfo){
    optionInfo.reset();
    Shared.toggleInfoView(optionInfo,false);
}
export async function confirmEditOption(optionInfo){
    const validity= Auth.inputCheck( optionInfo.querySelectorAll("input,textarea") );
    if(!validity) return;
    Shared.toggleInfoView(optionInfo,false);
    const form= new FormData(optionInfo);
    form.append('type','editOption');
    try{
        const request= await fetch("/myShop/index?request=manager",{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify(Object.fromEntries(form.entries()))
        });
        if(!request.ok) throw new Error();
        const response= await request.text();
        console.log(`result= ${response}`);
        //修改時間紀錄
    }catch(e){
        UI.error(e.stack);
    }
}
//新增規格
export function addNewOption(optionList){
    const newOption= document.getElementById('newOption').content.cloneNode(true);
    optionList.appendChild(newOption);
}