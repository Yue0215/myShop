import * as Util from "./util.js";
import * as Auth from "./auth.js";
import * as Product from "./product.js";



//停權會員帳號
export async function suspend(){
    Swal.fire({
        title: "Are you sure?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "rgb(210, 90, 90)",
        confirmButtonText: "Yes"
    }).then(async (result) => {
        if (result.isConfirmed) {
            try{
                localStorage.clear();
                const request= await fetch('/myShop/index?request=auth',{
                    method: "POST",
                    headers: {
                        "Content-Type":"application/json"
                    },
                    body: JSON.stringify({type:"logout"})
                });
                if(request.ok){
                    const response= await request.json();
                    if(response.status===true){
                        window.location.href= "/myShop/auth";
                    }else{
                        throw new Error();
                    }
                } 
            }catch(e){
                Util.error();
            }
        }
    });
}
//刪除會員帳號
// async function checkManagerInfo(managerInfo){
//     const validity= Auth.inputCheck( managerInfo.querySelectorAll("input:not([type=hidden])") );
//     if(!validity) return;
//     const form= new FormData(managerInfo);
//     const member= managerInfo.closest('.info').querySelector('.memberID').dataset.memberid;
//     form.append('member',member);
//     form.append('type','delMember');
//     try{
//         const request= await fetch('/myShop/index?request=manager',{
//             method: "POST",
//             headers: {
//                 "Content-Type":"application/json"
//             },
//             body: JSON.stringify(Object.fromEntries(form.entries()))
//         });
//         if(request.ok){
//             const response= await request.json();
//             if(response.status===true){
//                 return true;
//             }else{
//                 if(response.type=='wrongAccount'){
//                     Auth.prompt(managerInfo.querySelector('#managerAccountForDel+.prompt'),'帳號錯誤');
//                 }else if(response.type=='wrongPwd'){
//                     Auth.prompt(managerInfo.querySelector('#managerPasswordForDel+.prompt'),'密碼錯誤');
//                 }else{
//                     throw new Error();
//                 }
//                 return false;
//             }
//         }
//     }catch(e){
//         Util.error();
//         return false;
//     }
// }
export async function delAccount(managerInfo){
    const validity= Auth.inputCheck( managerInfo.querySelectorAll("input:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(managerInfo);
    const member= managerInfo.closest('.info').querySelector('.memberID').dataset.memberid;
    form.append('member',member);
    form.append('type','delMember');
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
                    title: "刪除成功!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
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
        Util.error();
    }
}