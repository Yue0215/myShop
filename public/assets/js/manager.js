import * as UI from "./ui.js";
import * as Util from "./util.js";
import * as Auth from "./auth.js";
import * as Product from "./product.js";



//停權會員帳號
export async function suspendMember(managerInfo){
    const validity= Auth.inputCheck( managerInfo.querySelectorAll("input:not([type=hidden]),textarea") );
    if(!validity) return;
    const form= new FormData(managerInfo);
    const member= managerInfo.closest('.memberInfo').querySelector('.memberID').dataset.memberid;
    form.append('member',member);
    form.append('type','suspendMember');
    // console.log(form);
    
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
                // console.log(2234);
                Swal.fire({
                    title: "已將會員停權",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                const info= document.getElementById(`infoDetail${member}`);
                const act= info.querySelector("button[data-bs-target^='#activateMember']");
                const sus= info.querySelector("button[data-bs-target^='#suspendMember']");
                sus.setAttribute('disabled','');
                sus.classList.replace('btn-outline-danger','btn-danger');
                sus.textContent= '停用中';
                act.removeAttribute('disabled');
                act.classList.replace('btn-success','btn-outline-success');
                act.textContent= '啟用';
                managerInfo.closest('.memberInfo').classList.replace('border-success','border-danger');
            }else{
                console.log(`type= ${response.type}`);
                if(response.type==='bothWrong'){
                    Auth.prompt(managerInfo.querySelector('#managerAccountForSus'),'帳號錯誤');
                    Auth.prompt(managerInfo.querySelector('#managerPasswordForSus'),'密碼錯誤');
                }else if(response.type==='wrongAccount'){
                    Auth.prompt(managerInfo.querySelector('#managerAccountForSus'),'帳號錯誤');
                }else if(response.type==='wrongPwd'){
                    Auth.prompt(managerInfo.querySelector('#managerPasswordForSus'),'密碼錯誤');
                }else{
                    throw new Error();
                }
            }
        }
    }catch(e){
        console.log(e.message);
        console.log(e.stack);
        UI.error();
    }
}


//刪除會員帳號
export async function delAccount(managerInfo){
    const validity= Auth.inputCheck( managerInfo.querySelectorAll("input:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(managerInfo);
    const member= managerInfo.closest('.memberInfo').querySelector('.memberID').dataset.memberid;
    form.append('member',member);
    form.append('type','delMember');    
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
                    title: "刪除成功",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                setTimeout(()=>{ managerInfo.closest('.memberInfo').remove() },1000);
            }else{
                console.log(`type= ${response.type}`);
                if(response.type==='bothWrong'){
                    Auth.prompt(managerInfo.querySelector('#managerAccountForDel'),'帳號錯誤');
                    Auth.prompt(managerInfo.querySelector('#managerPasswordForDel'),'密碼錯誤');
                }else if(response.type==='wrongAccount'){
                    Auth.prompt(managerInfo.querySelector('#managerAccountForDel'),'帳號錯誤');
                }else if(response.type==='wrongPwd'){
                    Auth.prompt(managerInfo.querySelector('#managerPasswordForDel'),'密碼錯誤');
                }else{
                    throw new Error();
                }
            }
        }
    }catch(e){
        UI.error();
    }
}