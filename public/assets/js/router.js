import * as UI from "./ui.js";
import * as Cart from "./cart.js";
import * as Order from "./order.js";
import * as Product from "./product.js";
import * as Auth from "./auth.js";
import * as Member from "./member.js";
import * as Manager from "./manager.js";

//導覽列點擊事件路由
export function clickInNav(target){
    let action='';
    if(target.closest("[data-action]")!=null) action= target.closest("[data-action]").dataset.action;
    switch(action){
        case 'navSearch':
            UI.closeNavbar();
            break;
        case 'navCart':
            Cart.clickCart();
            break;
        case 'navMember':
            Auth.checkStatus('member');
        default:
    }
}

//購物車頁面點擊事件路由
function clickInCart(action, target){
    switch(action){
        case 'addCart':
            Cart.clickCart();
            break;
        case 'plus':
            Cart.plusQuantity(target);
            break;
        case 'minus':
            Cart.minusQuantity(target);
            break;
        case 'cartOptChange':
            Cart.cartOptChange(target);
            break;
        case 'removeItem':
            Cart.removeItem(target);
            break;
        default:
    }
}

//訂單點擊事件路由
function clickInOrder(action, target){
    switch(action){
        case 'submitOrder':
            Order.submitOrder(target.form);
            break;
        default:
    }
}

//商品點擊事件路由
async function clickInProduct(action, target){
    switch(action){
        case 'saveItem':
            Product.saveItem(target);
            break;
        case 'plus':
            Product.plusQuantity(target);
            break;
        case 'minus':
            Product.minusQuantity(target);
            break;
        case 'addCart':
            await Product.addCart(target);
            break;
        case 'itemChange':
            Product.itemChange(target);
            break;
        case 'imgChange':
            Product.imgChange(target);
            break;
        case 'pageChange':
            Product.pageChange(target);
            break;
        case 'sortProducts':
            Product.sortProducts(target);
            break;
        case 'filterProducts':
            Product.filterProducts(target);
            break;
        case 'searchReset':
            Product.searchReset(target);
            break;
        default:

    }
}

//資料驗證點擊事件路由
async function clickInAuth(action, target){
    switch(action){
        case 'togglePwd':
            Auth.togglePwdStatus(target);
            break;
        case 'login':
            Auth.loginSubmit(target.closest('form'));
            break;
        case 'register':
            Auth.registerSubmit(target.closest('form'));
            break;
        case 'reset':
            Auth.reset();
        default:

    }
}

async function clickInMember(action, target){
    Auth.checkStatus(); //檢查登入時效
    switch(action){
        case 'logout':
            localStorage.clear();
            Member.logout();
            break;
        case 'editPersonalInfo':
            Member.editPersonalInfo(target.closest('form'));
            break;
        case 'confirmEdit':
            Member.confirmEdit(target.closest('form'));
            break;
        case 'cancelEdit':
            Member.cancelEdit(target.closest('form'));
            break;
        case 'addAddress':
            Member.addAddress(target);
            break;
        case 'delAddress':
            Member.delAddress(target);
            break;
        case 'changePassword':
            Member.changePassword(target.closest('form'));
            break
        case 'removeSavedItem':
            Member.removeSavedItem(target);
            break;
        default:

    }
}
async function clickInManager(action, target){
    // Auth.checkStatus(); //檢查登入時效
    switch(action){
        case 'sort':
            Manager.sort(target);
            break;
        case 'filterMembers':
            Manager.filterMembers(target);
            break;
        case 'deleteMember':
            Manager.deleteMember(target.closest('form'));
            break;
        case 'suspendMember':
            // console.log('dsafdsa');
            Manager.suspendMember(target.closest('form'));
            break;
        case 'activateMember':
            Manager.activateMember(target.closest('form'));
            break;
        case 'resetMemberPassword':
            Manager.resetMemberPassword(target.closest('form'));
            break;
        case 'editNote':
            Manager.editNote(target.closest('form'));
            break;
        case 'cancleEditNote':
            Manager.cancleEditNote(target.closest('form'));
            break;
        case 'confirmEditNote':
            Manager.confirmEditNote(target.closest('form'));
            break;
        case 'filterProducts':
            Manager.filterProducts(target);
            break;
        case 'editProductInfo':
            Manager.editProductInfo(target.closest('form'));
            break;
        case 'cancleEditProduct':
            Manager.cancleEditProduct(target.closest('form'));
            break;
        case 'addNewOption':
            Manager.addNewOption((target.closest('.modal-body')).querySelector('.row'));
            break;
        case 'editOptionInfo':
            Manager.editOptionInfo(target.closest('form'));
            break;
        case 'delImg':
            Manager.delImg(target);
            break;
        case 'cancleEditOption':
            Manager.cancleEditOption(target.closest('form'));
            break;
        case 'editNewsInfo':
            Manager.editNewsInfo(target.closest('form'));
            break;
        case 'cancleEditNews':
            Manager.cancleEditNews(target.closest('form'));
            break;
        case 'confirmEditNews':
            Manager.confirmEditNews(target.closest('form'));
            break;
        case 'logout':
            localStorage.clear();
            Member.logout();
            break;
        default:

    }
}

//非導覽列點擊事件路由
export async function clickAction(action, target){
    const page= document.body.id;
    switch(page){
        case 'cart':
            clickInCart(action, target);
            break;
        case 'order_check':
            clickInOrder(action, target);
            break;
        case 'home':
        case 'products':
        case 'single_product':
            await clickInProduct(action, target);
            break;
        case 'auth':
            await clickInAuth(action, target);
            break;
        case 'member':
            await clickInMember(action, target);
            break;
        case 'manager':
        case 'system_management':
            await clickInManager(action, target);
            break;
        default:

    }
}
