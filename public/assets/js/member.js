import * as Util from "./util.js";
import * as Auth from "./auth.js";
import * as Product from "./product.js";

//登出
export async function logout(){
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

//更改個人資料
export function editPersonalInfo(target){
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
    form.querySelector("[data-action=editPersonalInfo]").classList.toggle("hide",false);
    
    ( form.querySelectorAll(".inputField") ).forEach((i)=>{
        i.classList.toggle("hide",true);
    });
    ( form.querySelectorAll(".showField") ).forEach((i)=>{
        i.classList.toggle("hide",false);
    });
}
//刪除地址
export function delAddress(target){
    const item= target.closest(".addressItem");
    item.classList.add("del");
    window.setTimeout(()=>{
        item.remove();
    },1150);
}
//新增地址
export function addAddress(target){
    const form= target.closest("form");
    console.log(form);
    if(form.querySelectorAll("textarea[name='address[]']").length>1){
        Swal.fire({
            title: "There can't be more than 5 addresses.",
            icon: "error",
            showConfirmButton: false,
            timer: 1500
        });
    }else{

    }
}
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
                Util.error();
            }
        }
    });
}
//刪除收藏商品
export function delSavedItem(target){
    Swal.fire({
        title: "Are you sure?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "rgb(210, 90, 90)",
        confirmButtonText: "Yes"
    }).then(async (result) => {
        if (result.isConfirmed) {
            const item= target.closest(".savedItem");
            item.classList.add("del");
            window.setTimeout(()=>{
                item.remove();

            },1150);
        }
    })
}

