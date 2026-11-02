import * as Shared from "./shared.js";
import * as Auth from "../auth.js";

let originalNewsImg= '';

//公告相關操作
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
    Shared.toggleInfoView(newsInfo,false);
    newsInfo.querySelector('.unitImg').classList.toggle('d-none',false);
    newsInfo.querySelector('img').setAttribute('src',originalNewsImg);
}