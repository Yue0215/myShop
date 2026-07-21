//延遲函式
export function delay(ms){
    return new Promise((resolve)=>{
        setTimeout(resolve,ms);
    });
}

//通用防抖函式
export function debounce(func,delay){
    let timer;
    return function(...args){
        clearTimeout(timer);
        timer= setTimeout(()=>{func.apply(this,args)},delay);
    }
}

//貨幣金額格式
const formatter= new Intl.NumberFormat("zh-TW",{
    style: "currency",
    currency: "TWD",
    currencyDisplay: "code",
    maximumFractionDigits: 0
});
export function currency(amount){
    amount= Number(amount);
    return formatter.format(amount);
}

//錯誤提示
export function error(){
    Swal.fire({
        title: "Error",
        text: "Operation failed. Please try again later.",
        icon: "error",
        showConfirmButton: false,
        timer: 2500
    });
}