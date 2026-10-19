import * as Auth from "./auth.js";

export function submitOrder(orderInfo){
    const validity= Auth.inputCheck( orderInfo.querySelectorAll("input:not([type=hidden]),select:not([type=hidden])") );
    if(!validity) return;
    const form= new FormData(orderInfo);
    form.append("type","submit");

}