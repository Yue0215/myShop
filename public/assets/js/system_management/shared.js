import * as UI from "../ui.js";
import { errorHandler } from "../util.js";

//會員、商品、最新消息資料顯示
export async function showInfo(type,id){
    try{
        const request= await fetch("/myShop/index?request=manager",{
            method: "POST",
            headers:{
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                type: 'fillInfo',
                contentType: type,
                id: id
            })
        });
        if(!request.ok) throw new Error();
        const response= await request.text();
        return response;
    }catch(e){
        errorHandler(e);
        return null;
    }
}
//排序
export async function sort(target){
    target.closest(".dropdown-menu").querySelectorAll('button[data-action="sort"]').forEach((b)=>{b.classList.remove('active')});
    target.closest("[data-action]").classList.add('active');
    const sort= target.closest("[data-action]").dataset.sortby;
    if(!sort) return;
    const params= new URLSearchParams(window.location.search);
    params.set('sortby',sort);
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    // console.log(url);
    await UI.fetchAndUpdate(url,".content");
}

//點擊編輯時的共同欄位處理
export function toggleInfoView(form,editable){
    //按鈕顯示切換
    form.querySelector('.editInfo').classList.toggle('hide',editable);
    form.querySelector('.editOption').classList.toggle('hide',!editable);
    let isFirst= true;
    ( form.querySelectorAll('.inputField') ).forEach((i)=>{
        const inputElement= i.querySelector('input,textarea,select');
        if(!inputElement) return;
        inputElement.classList.remove('border','border-warning');
        if(inputElement.tagName==='INPUT' || inputElement.tagName==='TEXTAREA'){
            inputElement.readOnly= !editable;
        }else if(inputElement.tagName==='SELECT'){
            inputElement.disabled= !editable;
        }
        if(editable){
            inputElement.classList.replace('form-control-plaintext','form-control');
            if(isFirst){
                inputElement.focus();
                isFirst= false;
            }
        }else{
            inputElement.classList.remove("wrong");
            i.querySelector('.prompt').textContent= "";
            inputElement.classList.replace('form-control','form-control-plaintext');
        }
    });
    
    //照片欄位
    form.querySelector('#noImg')?.classList.toggle('hide',editable);
    ( form.querySelectorAll('button[data-action="delImg"]') )?.forEach((i)=>{ i.classList.toggle('hide',!editable); });
    form.querySelector('input[type="file"]').classList.toggle('hide',!editable);
}
//點擊刪除照片按鍵
export function delImg(target){
    const unitImg= target.closest('.unitImg');
    unitImg.classList.add('d-none');
    unitImg.querySelector('img').removeAttribute('src');
    const input= document.querySelector('.unitImg~.inputField>input');
    if(input){
        input.value='';
        input.classList.remove('border','border-warning');
    }
}

export function clearOptions(form){
    form.querySelectorAll('input').forEach((i)=>{
        const type= i.type;
        // console.log(i.type);
        if(type==='checkbox'){
            i.checked= false;
        }else if(type==='date'){
            i.value= '';
        }
    });
    // form.querySelector('button[data-filter]').disabled= true;
}