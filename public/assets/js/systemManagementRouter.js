import * as Member from "./system_management/member.js";
import * as Product from "./system_management/product.js";
import * as News from "./system_management/news.js";
import * as Shared from "./system_management/shared.js";


export async function clickInSystemManagement(action, target){
    const page= target.closest("[data-manager]")?.dataset.manager??'';
    switch(page){
        case 'member':
            clickInMember(action, target);
            break;
        case 'product':
            clickInProduct(action, target);
            break;
        case 'news':
            clickInNews(action, target);
            break;
        default:
            clickInShared(action, target);
    }
}
async function clickInMember(action, target){
    switch(action){
        case 'filterMembers':
            Member.filterMembers(target);
            break;
        case 'deleteMember':
            Member.deleteMember(target.closest('form'));
            break;
        case 'suspendMember':
            Member.suspendMember(target.closest('form'));
            break;
        case 'activateMember':
            Member.activateMember(target.closest('form'));
            break;
        case 'resetMemberPassword':
            Member.resetMemberPassword(target.closest('form'));
            break;
        case 'editNote':
            Member.editNote(target.closest('form'));
            break;
        case 'cancleEditNote':
            Member.cancleEditNote(target.closest('form'));
            break;
        case 'confirmEditNote':
            Member.confirmEditNote(target.closest('form'));
            break;
        default:
    }
}
async function clickInProduct(action, target){
    switch(action){
        case 'filterProducts':
            Product.filterProducts(target);
            break;
        case 'editProductInfo':
            Product.editProductInfo(target.closest('form'));
            break;
        case 'cancleEditProduct':
            Product.cancleEditProduct(target.closest('form'));
            break;
        case 'addNewOption':
            Product.addNewOption((target.closest('.modal-body')).querySelector('.row'));
            break;
        case 'editOptionInfo':
            Product.editOptionInfo(target.closest('form'));
            break;
        case 'cancleEditOption':
            Product.cancleEditOption(target.closest('form'));
            break;
        default:
    }
}
async function clickInNews(action, target){
    switch(action){
        case 'filterNews':
            News.filterNews(target);
            break;
        case 'editNewsInfo':
            News.editNewsInfo(target.closest('form'));
            break;
        case 'cancleEditNews':
            News.cancleEditNews(target.closest('form'));
            break;
        case 'confirmEditNews':
            News.confirmEditNews(target.closest('form'));
            break;
        case 'addNews':
            News.addNews(target.closest('form'));
            break;
        case 'deleteNews':
            News.deleteNews(target.closest('form'));
            break;
        default:
    }
}
async function clickInShared(action, target){
    switch(action){
        case 'sort':
            Shared.sort(target);
            break;
        case 'delImg':
            Shared.delImg(target);
            break;
        case 'clearOptions':
            Shared.clearOptions(target.closest('form'));
            break;
        default:
    }
}


