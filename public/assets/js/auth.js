import * as UI from "./ui.js";
import * as Util from "./util.js";

//切換時清空表單內容
export function reset(){
    document.getElementById("loginForm").reset();
    document.getElementById("registerForm").reset();
    document.querySelectorAll(".wrong").forEach((i)=>{
        i.classList.remove("wrong");
    });
    document.querySelectorAll(".prompt").forEach((i)=>{
        i.textContent= "";
    })
}

//檢查登入時效
export async function checkStatus(des=""){
    console.log('check!');
    try{
        const request= await fetch('/myShop/index?request=auth',{
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify({type:"check"})
        });
        if(request.ok){
            const response= await request.json();
            // const response= await request.text();
            // console.log(response);
            if(response.status===true){
                if(des!=="") window.location.href= `/myShop/${des}`;
            }else{
                window.location.href= "/myShop/auth";
            }
        } 
    }catch(e){
        console.log(e.stack);
        UI.error();
    }
}

//切換密碼欄位呈現
export function togglePwdStatus(target){
    const btn= target.closest("button");
    if(!btn.matches(".showPwd") && !btn.matches(".hidePwd")) return;
    const input= target.closest(".inputField"); 
    if(btn.matches(".hidePwd")){
        input.querySelector("input[type='password']").type= "text";
        input.querySelector(".showPwd").classList.toggle("hide",false);
        input.querySelector(".hidePwd").classList.toggle("hide",true);
    }else if(btn.matches(".showPwd")){
        input.querySelector("input[type='text']").type= "password";
        input.querySelector(".showPwd").classList.toggle("hide",true);
        input.querySelector(".hidePwd").classList.toggle("hide",false);
    }
}

//資訊錯誤提示
export function prompt(target,content){
    // console.log(target);
    if(content===""){
        target.classList.remove("wrong");
    }else{
        target.classList.add("wrong");
    }
    target.closest(".inputField").querySelector(".prompt").textContent= content;
    
}
//輸入欄位檢查
export function inputCheck(inputs){
    let pwd= '', validity= true;
    inputs.forEach((i)=>{
        if(i.validity.valueMissing){
            prompt(i,"此為必填項");
            validity= false;
        }else if(i.validity.typeMismatch || i.validity.patternMismatch || i.validity.tooShort){
            prompt(i,"請輸入正確格式資料");
            validity= false;
        }else if(i.validity.rangeUnderflow || i.validity.rangeOverflow){
            prompt(i,"請輸入正確範圍資料");
            validity= false;
        }else if(i.name=="passwordCheck" && i.value!==pwd){
            prompt(i,"與密碼不相同");
            validity= false;
        }else{
            prompt(i,"");
        }
        if(i.name=="password") pwd= i.value;
    });
    return validity;
}

//監聽登入/註冊表單送出
export async function loginSubmit(loginForm){
    const validity= inputCheck( loginForm.querySelectorAll("input:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(loginForm);
    form.append("type","login");
    const account= loginForm.querySelector("#accountL");
    const password= loginForm.querySelector("#pwdL");
    try{
        const request= await fetch('/myShop/index?request=auth',{
            method: "POST",
            headers: {
                "Content-Type":"application/json"
            },
            body: JSON.stringify(Object.fromEntries(form.entries()))
        });
        if(request.ok){
            const response= await request.json();
            // const response= await request.text();
            if(response.status===true){
                await Util.delay(200);
                Swal.fire({
                    title: "登入成功!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                localStorage.setItem("nowCart",response.nowCart??[]);
                if(response.role==='manager'){
                    window.setTimeout(()=>{ window.location.href= "/myShop/manager"; },1500);
                }else{
                    window.setTimeout(()=>{ window.location.href= "/myShop/member"; },1500);
                }
            }else{
                switch(response.type){
                    //不存在此帳號
                    case "notExists":
                        prompt(account,"帳號不存在");
                        break;
                    //帳號輸入錯誤(管理者)
                    case "wrongAccount":
                        console.log('帳號錯誤');
                        prompt(account,"帳號錯誤");
                        break;
                    //密碼錯誤
                    case "wrongPwd":
                        prompt(password,"密碼錯誤");
                        break;
                    case "exception":
                        prompt(account,"帳號狀態異常，請聯繫客服處理");
                        break;
                    case "suspended":
                        prompt(account,"帳號已被停權，請聯繫客服處理");
                        break;
                    default:
                }
                
            }
        } 
    }catch(e){
        console.log(e.stack);
        UI.error(e.stack);
    }
}
export async function registerSubmit(registerForm){
    const validity= inputCheck( registerForm.querySelectorAll("input:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(registerForm);
    form.append("type","register");
    const account= registerForm.querySelector("#accountR");

    try{
        const request= await fetch('/myShop/index?request=auth',{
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
                Swal.fire({
                    title: "註冊成功!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 1500
                });
                window.setTimeout(()=>{ window.location.href= "/myShop/member"; },1500);
            }else{
                switch(response.type){
                    //存在此帳號
                    case "exists":
                        prompt(account,"此帳號已存在");
                        break;
                    case "fail":
                        prompt(account,"註冊失敗，請稍後再試");
                        break;
                    default:
                }
                
            }
        } 
    }catch(e){
        console.log(e.stack);

        UI.error();
    }
}
