import * as Shared from "./shared.js";
import * as Auth from "../auth.js";
import * as UI from "../ui.js";
import * as Util from "../util.js";

let originalNewsImg= '';

//公告相關操作
// export async function filterNews(target){
//     const filter= target.closest("[data-action]").dataset.filter;
//     if(!filter) return;
//     const params= new URLSearchParams(window.location.search);
//     const form= target.closest('form');
//     switch(filter){
//         case 'status':
//             const statusOptions= new FormData(form);
//             if(statusOptions.getAll('status[]').length===0) break;
//             params.set('status',(statusOptions.getAll('status[]')).join(','));
//             break;
//         case 'dateRange':
//             const priceRange= new FormData(form);
//             if(priceRange.get('minDate')=='' && priceRange.get('maxDate')=='') break;
//             if(priceRange.get('minDate')!=='') params.set('min',priceRange.get('minDate'));
//             if(priceRange.get('maxDate')!=='') params.set('max',priceRange.get('maxDate'));
//             break;
//         default:
//     }
//     const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
//     await UI.fetchAndUpdate(url,".content");
//     bootstrap.Dropdown.getOrCreateInstance(target.closest('.dropdown-menu')).hide();
// }
export async function filterNews(target){
    // const filter= target.closest("[data-action]").dataset.filter;
    // if(!filter) return;
    const params= new URLSearchParams(window.location.search);
    const form= target.closest('form');
    const options= new FormData(form);
    if(options.getAll('status[]').length!==0){
        params.set('status',(options.getAll('status[]')).join(','));
    }else{
        params.delete('status');
    }
    if(options.get('minDate')!==''){
        params.set('minDate',options.get('minDate'));
    }else{
        params.delete('minDate');
    }
    if(options.get('maxDate')!==''){
        params.set('maxDate',options.get('maxDate'));
    }else{
        params.delete('maxDate');
    }
    const url= `${window.location.href.split('?')[0]}?${params.toString()}`;
    // console.log(url.toString());
    await UI.fetchAndUpdate(url,".content");
    bootstrap.Dropdown.getOrCreateInstance(target.closest('.dropdown-menu')).hide();
}
export function editNewsInfo(info){
    originalNewsImg= info.querySelector('img').src;
    Shared.toggleInfoView(info,true);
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
            Shared.toggleInfoView(newsInfo,false);
            const newsId= Number(newsInfo.querySelector(`button[data-action]`).dataset.newsid);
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
    Shared.toggleInfoView(newsInfo,false);
    newsInfo.querySelector('.unitImg').classList.toggle('d-none',false);
    newsInfo.querySelector('img').setAttribute('src',originalNewsImg);
}
export function showImg(file){
    if(!file){
        return {status:false,reason:'檔案上傳失敗'};
    }else if(file.type!=='image/jpeg' && file.type!=='image/png'){
        return {status:false,reason:'請上傳合法檔案'};
    }

    const url= URL.createObjectURL(file);
    return {status:true,url:url};
}
export async function addNews(newsInfo){
    const validity= Auth.inputCheck( newsInfo.querySelectorAll("textarea,select,input") );
    if(!validity) return;
    const form= new FormData(newsInfo);
    form.append('type','addNews');
    console.log(JSON.stringify(Object.fromEntries(form.entries())));
    try{
        const request= await fetch('/myShop/index?request=manager',{
            method: "POST",
            body: form
        });
        if(request.ok){
            const response= await request.json();
            // const response= await request.text();
            // console.log(response);
            if(response.status===true){
                bootstrap.Modal.getOrCreateInstance(newsInfo.closest('.modal')).hide();
                await Util.delay(300);
                Swal.fire({
                    title: '新增成功',
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
            }else{
                throw new Error(response.type);
            }
        }
    }catch(e){
        UI.error(e.stack);
    }
}
export async function deleteNews(managerInfo){
    console.log(`managerInfo: ${managerInfo}`);
    const validity= Auth.inputCheck( managerInfo.querySelectorAll("input") );
    if(!validity) return;
    
    // Swal.fire({
    //     title: "確定刪除公告嗎?",
    //     icon: "warning",
    //     showCancelButton: true,
    //     confirmButtonColor: "rgb(210, 90, 90)",
    //     confirmButtonText: "Yes"
    // }).then(async (result) => {
    //     if (result.isConfirmed) {
            const form= new FormData(managerInfo);
            const newsid= Number(managerInfo.querySelector(`button[data-action]`).dataset.newsid);
            form.append('news',newsid);
            form.append('type','deleteNews');
            try{
                const request= await fetch('/myShop/index?request=manager',{
                    method: "POST",
                    body: form
                });
                if(request.ok){
                    const response= await request.json();
                    // const response= await request.text();
                    // console.log(response);
                    
                    if(response.status===true){
                        bootstrap.Modal.getOrCreateInstance(managerInfo.closest('.modal')).hide();
                        await Util.delay(300);
                        Swal.fire({
                            title: '公告刪除成功',
                            icon: "success",
                            showConfirmButton: false,
                            timer: 1500
                        });
        
                    }else{
                        managerInfo.querySelector('input[id^=managerPassword]').value='';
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
        // }
    // })
}