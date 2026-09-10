import * as UI from "./ui.js";
import * as Util from "./util.js";
import * as Auth from "./auth.js";
import * as Product from "./product.js";

//登出
export async function logout(){
    Swal.fire({
        title: "確認登出?",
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
                UI.error(e.stack);
            }
        }
    });
}

//更改個人資料
export function editPersonalInfo(target){
    console.log('edit!');
    const form= target.closest("form");
    ( form.querySelectorAll(".showField") ).forEach((i)=>{
        i.classList.toggle("hide",true);
    });
    let isFirst= true;
    ( form.querySelectorAll(".inputField") ).forEach((i)=>{
        i.classList.toggle("hide",false);
        if(isFirst){
            i.focus();
            isFirst= false;
        }
    });
    document.getElementById("editOpt").classList.toggle("hide",false);
    target.classList.toggle("hide",true);
}
//取消
export function cancelEdit(target){
    document.getElementById("editOpt").classList.toggle("hide",true);
    const form= target.closest("form");
    form.reset();
    form.querySelector("[data-action=editPersonalInfo]").classList.toggle("hide",false);
    
    ( form.querySelectorAll(".inputField") ).forEach((i)=>{
        i.classList.toggle("hide",true);
    });
    ( form.querySelectorAll(".showField") ).forEach((i)=>{
        i.classList.toggle("hide",false);
    });
}
//刪除地址
// export function delAddress(target){
//     const item= target.closest(".addressItem");
//     item.classList.add("del");
//     window.setTimeout(()=>{
//         item.remove();
//     },1150);
// }
// //新增地址
// export function addAddress(target){
//     console.log('新增地址');
//     const form= target.closest("form");
//     console.log(form);
//     if(form.querySelectorAll("textarea[name='address[]']").length>5){
//         Swal.fire({
//             title: "最多儲存5個地址",
//             icon: "error",
//             showConfirmButton: false,
//             timer: 1500
//         });
//     }else if(form.querySelector("textarea[name='address[]']").value=='no information'){
//         Swal.fire({
//             title: "請先修改第一筆資料",
//             icon: "error",
//             showConfirmButton: false,
//             timer: 1500
//         });
//     }else{
//         const newAddress= document.getElementById('newAddressTemplate').content.cloneNode(true);
//         document.querySelector("button[data-action='addAddress']").parentElement.before(newAddress);
        
//     }
// }
//送出
export async function submitEdit(target){
    Swal.fire({
        title: "Are you sure?",
        icon: "question",
        showCancelButton: true,
        // confirmButtonColor: "rgb(210, 90, 90)",
        confirmButtonText: "Yes"
    }).then(async (result) => {
        if (result.isConfirmed) {
            console.log('submit');
            try{
                const form= target.closest("form");
                const validity= Auth.inputCheck( form.querySelectorAll("input") );
                if(!validity) return;
                // const form= new FormData(target.closest("form"));
                // form.append("type","info");
                // const request= await fetch('/myShop/index?request=editPersonalInfo',{
                //     method: "POST",
                //     headers: {
                //         "Content-Type":"application/json"
                //     },
                //     body: JSON.stringify(Object.fromEntries(form.entries()))
                // });
                // if(request.ok){
                //     const response= await request.json();
                //     if(response.status===true){
                //         Swal.fire({
                //             title: "Edit success!",
                //             icon: "success",
                //             showConfirmButton: false,
                //             timer: 1500
                //         });
                //     }else{
                //         Swal.fire({
                //             title: "Edit fail, please try again later.",
                //             icon: "error",
                //             showConfirmButton: false,
                //             timer: 1500
                //         });
                //     }
                // } 
            }catch(e){
                UI.error(e.stack);
            }
        }
    });
}
//更改密碼
export async function changePassword(info){
    const validity= Auth.inputCheck( info.querySelectorAll("input:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(info);
    const member= document.querySelector("label[for='account']~.showField .memberInfoValue").textContent;
    form.append('member',member);
    form.append('type','changePassword');
    
    try{
        const request= await fetch('/myShop/index?request=member',{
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
                bootstrap.Modal.getOrCreateInstance(info.closest('.modal')).hide();
                // console.log(2234);
                Swal.fire({
                    title: "密碼更改成功!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
            }else{
                // console.log(`type= ${response.type}`);
                if(response.type==='wrongPwd'){
                    Auth.prompt(document.querySelector('#oldPwd'),'密碼錯誤');
                }else{
                    throw new Error();
                }
            }
        }
    }catch(e){
        console.log(e.stack);
        UI.error(e.stack);
    }
}

//刪除收藏商品
export function removeSavedItem(target){
    Swal.fire({
        title: "確定從收藏中刪除商品嗎?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "rgb(210, 90, 90)",
        confirmButtonText: "Yes"
    }).then(async (result) => {
        if (result.isConfirmed) {
            const container= target.closest(".row");
            const item= target.closest(".savedItem");
            item.classList.add("remove");
            try{
                const request= await fetch('/myShop/index?request=save',{
                    method: "POST",
                    headers: {
                        "Content-Type":"application/json"
                    },
                    body: JSON.stringify({
                        type:"remove",
                        item: item.dataset.id
                    })
                });
                if(request.ok){
                    const response= await request.json();
                    // const response= await request.text();
                    // console.log(response);
                    if(response.status===true){
                        window.setTimeout(()=>{
                            item.closest(".col").remove();
                            if(container.querySelectorAll('.col').length===0){
                                const noSavedItems= document.getElementById("noSavedItems").content.cloneNode(true);
                                container.innerHTML="";
                                container.appendChild(noSavedItems);
                            }
                        },900);
                    }
                }
            }catch(e){
                console.log(e.stack);
            }
            
        }
    })
}

