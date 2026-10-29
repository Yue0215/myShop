import * as UI from "./ui.js";
import * as Util from "./util.js";
import * as Auth from "./auth.js";
import * as Product from "./product.js";

let originalNewsImg= '';
let originalProductImgs= [];
let originalOptionImgs= [];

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
        UI.error(e.stack);
        return '';
    }
}
//排序
export async function sort(target){    
    const sort= target.closest("[data-action]").dataset.sortby;
    if(!sort) return;
    const params= new URLSearchParams(window.location.search);
    params.set('sortby',sort);
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    console.log(url);
    await UI.fetchAndUpdate(url,".content");
}
//會員相關操作
//會員詳細資訊
// export async function showMemberInfo(memberId){
//     try{
//         const request= await fetch("/myShop/index?request=manager",{
//             method: "POST",
//             headers:{
//                 "Content-Type": "application/json"
//             },
//             body: JSON.stringify({
//                 type: 'fillInfo',
//                 id: memberId
//             })
//         });
//         if(!request.ok) throw new Error();
//         const response= await request.text();
//         return response;
//     }catch(e){
//         UI.error(e.stack);
//         return '';
//     }
// }

//編輯會員備註
export function editNote(noteField){
    toggleNoteView(noteField,true);
}
//取消
export function cancleEditNote(noteField){
    noteField.reset();
    toggleNoteView(noteField,false);
}
function toggleNoteView(noteField,editable){
    noteField.querySelectorAll('button[data-action="confirmEditNote"],button[data-action="cancleEditNote"]').forEach((btn)=>btn.classList.toggle("hide",!editable));
    noteField.querySelector('button[data-action="editNote"]').classList.toggle("hide",editable);
    const note= noteField.querySelector('textarea#note');
    note.readOnly= !editable;
    if(editable){
        note.classList.replace('form-control-plaintext','form-control');
        note.focus();
    }else{
        note.classList.replace('form-control','form-control-plaintext');
    }
}

//確認
export async function confirmEditNote(noteField){
    const form= new FormData(noteField);
    const memberId= noteField.querySelector('button[data-action="confirmEditNote"]').dataset.memberid;
    form.append('member',memberId);
    form.append('type','editNote');
    try{
        const request= await fetch('/myShop/index?request=manager',{
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify(Object.fromEntries(form.entries()))
        });
        if(request.ok){
            const response= await request.json();
            // const response= await request.text();
            // console.log(response);
            if(response.status===true){
                toggleNoteView(noteField,false);
                const note= noteField.querySelector('textarea#note');
                note.defaultValue= note.value;
            }else{
                throw new Error();
            }
        }
    }catch(e){
        UI.error(e.stack);
    }
}

//停權會員帳號
export async function suspendMember(managerInfo){
    await manageMemberAccount(managerInfo,'suspendMember','已將會員停權');
}
//啟用會員帳號
export async function activateMember(managerInfo){
    await manageMemberAccount(managerInfo,'activateMember','已啟用會員帳號');
}

//刪除會員帳號
export async function deleteMember(managerInfo){
    await manageMemberAccount(managerInfo,'deleteMember','已註銷會員帳號');
}

//重設會員密碼
export async function resetMemberPassword(managerInfo){
    await manageMemberAccount(managerInfo,'resetMemberPassword','已重設會員密碼');
}


//會員帳號操作
async function manageMemberAccount(managerInfo,action,promptTitle){
    const validity= Auth.inputCheck( managerInfo.querySelectorAll("input,textarea") );
    if(!validity) return;
    const form= new FormData(managerInfo);
    const memberId= managerInfo.querySelector(`button[data-action="${action}"]`).dataset.memberid;
    form.append('member',memberId);
    form.append('type','manageMemberAccount');
    form.append('action',action);    
    try{
        const request= await fetch('/myShop/index?request=manager',{
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify(Object.fromEntries(form.entries()))
        });
        if(request.ok){
            const response= await request.json();
            // const response= await request.text();
            // console.log(response);
            
            if(response.status===true){
                bootstrap.Modal.getOrCreateInstance(managerInfo.closest('.modal')).hide();
                Swal.fire({
                    title: promptTitle,
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });

                switch(action){
                    case 'suspendMember':
                        document.querySelector(`.memberInfo[data-memberid="${memberId}"] .border-primary`).classList.replace('border-primary','border-secondary');
                        break;
                    case 'activateMember':
                        document.querySelector(`.memberInfo[data-memberid="${memberId}"] .border-secondary`).classList.replace('border-secondary','border-primary');
                        break;
                    case 'deleteMember':
                        break;
                }
            }else{
                (managerInfo.querySelectorAll('input[id^="managerPassword"]')).forEach((input)=> input.value='');
                if(response.type==='wrongPwd'){
                    Auth.prompt(managerInfo.querySelector('input[id^=managerPassword]'),'密碼錯誤');
                }else{
                    throw new Error();
                }
            }
        }
    }catch(e){
        UI.error(e.stack);
    }
}

export async function filterMembers(target){
    const filter= target.closest("[data-action]").dataset.filter;
    if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    switch(filter){
        case 'status':
            const form= target.closest('form');
            const statusOptions= new FormData(form);
            // console.log(statusOptions.getAll('status[]'));
            if(statusOptions.getAll('status[]').length===0) return;
            params.set('status',(statusOptions.getAll('status[]')).join(','));
            
            break;
        default:
    }
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    // console.log(`url= ${url}`);
    await UI.fetchAndUpdate(url,".content");
}

//商品相關操作
//商品篩選
export async function filterProducts(target){
    const filter= target.closest("[data-action]").dataset.filter;
    if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    switch(filter){
        case 'priceRange':
            const form= target.closest('form');
            const priceRange= new FormData(form);
            if(priceRange.get('minPrice')=='' && priceRange.get('maxPrice')=='') return;
            if(priceRange.get('minPrice')!=='') params.set('min',priceRange.get('minPrice'));
            if(priceRange.get('maxPrice')!=='') params.set('max',priceRange.get('maxPrice'));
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
//     toggleInfoView(info,true);
// }

export function editProductInfo(info){
    originalProductImgs= Array.from(info.querySelectorAll('img'),img=>img.src);
    toggleInfoView(info,true);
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
    toggleInfoView(info,false);
    info.querySelector('[data-bs-target="#productOptionsInfoDetail"]').disabled= false;
    //搜尋關鍵字欄位
    ( info.querySelectorAll('button[data-action="delSearchWord"]') ).forEach((i)=>{
        console.log(i);       
        i.closest('div').classList.remove('mx-2');
        i.classList.add('hide'); 
    });
    //商品照復原
}

//點擊刪除照片按鍵
export function delImg(target){
    const unitImg= target.closest('.unitImg');
    unitImg.classList.add('d-none');
    unitImg.querySelector('img').removeAttribute('src');
}

//點擊編輯時的共同欄位處理
function toggleInfoView(form,editable){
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

//規格
//編輯商品規格資訊
export function editOptionInfo(optionInfo){
    originalOptionImgs= Array.from(optionInfo.querySelectorAll('img'),img=>img.src);
    toggleInfoView(optionInfo,true);
}
export function cancleEditOption(optionInfo){
    optionInfo.reset();
    toggleInfoView(optionInfo,false);
}
export async function confirmEditOption(optionInfo){
    const validity= Auth.inputCheck( optionInfo.querySelectorAll("input,textarea") );
    if(!validity) return;
    toggleInfoView(optionInfo,false);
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

//公告相關操作
export function editNewsInfo(info){
    originalNewsImg= info.querySelector('img').src;
    toggleInfoView(info,true);
}
export async function confirmEditNews(newsInfo){
    const validity= Auth.inputCheck( newsInfo.querySelectorAll("input,textarea,select") );
    if(!validity) return;
    //照片欄位檢查
    if(newsInfo.querySelectorAll('.unitImg').length<1){
        const inputField= newsInfo.querySelector('.unitImg~.inputField');
        inputField.querySelector('input').classList.add('wrong');
        inputField.querySelector('.prompt').textContent= '至少需要一張照片';
        return;
    }
    Swal.fire({
        title: "確定保存公告的修改嗎?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "rgb(210, 90, 90)",
        confirmButtonText: "Yes"
    }).then(async (result) => {
        if (result.isConfirmed) {
            const form= new FormData(newsInfo);
            toggleInfoView(newsInfo,false);
            const newsId= Number(newsInfo.querySelector('#id').textContent);
            const lTime= newsInfo.querySelector('#launchedTime').textContent;
            const rTime= newsInfo.querySelector('#removedTime').textContent;
            form.append('type','editNews');
            form.append('id',newsId);
            form.append('launchedTime',(lTime==='暫無資料'?'':lTime));
            form.append('removedTime',(rTime==='暫無資料'?'':rTime));
            
            try{
                const request= await fetch("/myShop/index?request=manager",{
                    method: "POST",
                    body: form
                });
                if(!request.ok) throw new Error();
                // const response= await request.text();
                const response= await request.json();
                if(response.status===true){
                    bootstrap.Modal.getOrCreateInstance(newsInfo.closest('.modal')).hide();
                    await Util.delay(300);
                    Swal.fire({
                        title: '修改成功',
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1500
                    });
                }else{
                    throw new Error(response.type);
                    // console.log(`result= ${response.type}`);
                }
                // console.log(`result= ${response}`);
                //修改時間紀錄
            }catch(e){
                UI.error(e.stack);
            }
        }
    });
}

//取消編輯
export function cancleEditNews(newsInfo){
    newsInfo.reset();
    toggleInfoView(newsInfo,false);
    newsInfo.querySelector('.unitImg').classList.toggle('d-none',false);
    newsInfo.querySelector('img').setAttribute('src',originalNewsImg);
}