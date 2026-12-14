import * as UI from "./ui.js";
import * as Product from './product.js';
import * as Shared from './system_management/shared.js';

//modal關閉中事件: 若內部存在焦點則移除
document.addEventListener('hide.bs.modal', function (e) {
    e.target.querySelector("form")?.reset();
    UI.modalBlur(e.target);
});
//modal關閉後事件:商品modal重置
document.querySelectorAll('.itemInfo.popItem')?.forEach((v)=>v.addEventListener('hidden.bs.modal', function (e) {
    Product.closeItem(e.target);
}))

//管理者頁面會員操作

//會員資訊詳情(從會員按鈕點擊或從重設密碼/帳號狀態取消)
let memberInfoExists= false;
document.getElementById('memberInfoDetail')?.addEventListener('show.bs.modal',async function(e){
    if(memberInfoExists){
        memberInfoExists= false;
        return;
    }
    e.preventDefault();
    if(!e.relatedTarget?.dataset.memberid) return;
    const memberId= Number(e.relatedTarget.dataset.memberid);
    const modalContent= document.querySelector("#memberInfoDetail .modal-content");
    const result= await Shared.showInfo('member',memberId);
    if(result===null) return;
    modalContent.innerHTML= result;
    //初始化popover
    modalContent.querySelectorAll('[data-bs-toggle="popover"]').forEach(function (popover) {
        new bootstrap.Popover(popover, {
            container: this
        });
    }, this);
    memberInfoExists= true;
    bootstrap.Modal.getOrCreateInstance(this).show();
});
// document.getElementById('memberInfoDetail')?.addEventListener('show.bs.modal', async function(e) {

//     console.log('1. show.bs.modal 觸發');

//     e.preventDefault();

//     if (!e.relatedTarget?.dataset.memberid) {
//         console.log('2. 沒有 memberid');
//         return;
//     }

//     const memberId = Number(e.relatedTarget.dataset.memberid);

//     const modalContent = this.querySelector(".modal-content");

//     const result = await Shared.showInfo('member', memberId);

//     console.log('3. AJAX 結果：', result);

//     if (result === null) {
//         console.log('4. AJAX 失敗');
//         return;
//     }

//     modalContent.innerHTML = result;

//     console.log('5. 準備重新開啟 Modal');

//     bootstrap.Modal.getOrCreateInstance(this).show();

// });
// 註銷/停權/啟用/重設密碼視窗
document.querySelectorAll('.manageMemberAccount').forEach(function(element){
        element.addEventListener('show.bs.modal',function(e){
        const memberId= Number(e.relatedTarget.dataset.memberid ?? e.relatedTarget.closest('.memberInfo').dataset.memberid);
            e.target.querySelectorAll('button[data-memberid]').forEach(function(button){ button.dataset.memberid= memberId });

            const memberName= e.relatedTarget.dataset.membername ?? e.relatedTarget.closest('.memberInfo').dataset.membername;
            const title= e.target.querySelector('form h2');
            if(!title.textContent.includes(memberName)) title.textContent+= ` (${memberName})`;
    });
});

//管理者頁面商品資訊
let productInfoExists= false;
document.getElementById('productInfoDetail')?.addEventListener('show.bs.modal',async function(e){
    if(productInfoExists){
        productInfoExists= false;
        return;
    }
    e.preventDefault();
    if(!e.relatedTarget?.dataset.productid) return;
    const productId= Number(e.relatedTarget?.dataset.productid);
    const modalContent= document.querySelector("#productInfoDetail .modal-content");
    const result= await Shared.showInfo('product',productId);
    if(!result) return;
    modalContent.innerHTML= result;
    productInfoExists= true;
    bootstrap.Modal.getOrCreateInstance(this).show();
});


// function closeItem(item){
//     const option= item.querySelector(".itemOption>button:not(:disabled)");
//     //商品照重置
//     ( item.querySelectorAll(".carousel-item") ).forEach((i)=>{
//         i.classList.toggle("active", false);
//     });
//     const slide= Number(option.getAttribute('data-bs-slide-to'))+1;
//     item.querySelector(`.carousel-item:nth-child(${slide})`).classList.toggle('active', true);
//     //商品選項重置
//     ( item.querySelectorAll("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']") ).forEach((i)=>{
//         i.classList.toggle("active", false);
//     });
//     item.querySelector("[data-bs-target^='#itemCarousel'][data-bs-target$='_2']").classList.toggle('active', true);
//     //商品數量、價格重置
//     Product.setOptionData(item.querySelector(".priceAndQuantity"),option.dataset.price,option.dataset.stock,1);
// }
let newsInfoExists= false;
document.getElementById('newsInfoDetail')?.addEventListener('show.bs.modal',async function(e){
    if(newsInfoExists){
        newsInfoExists= false;
        return;
    }
    e.preventDefault();
    if(!e.relatedTarget?.dataset.newsid) return;
    const newsId= Number(e.relatedTarget.dataset.newsid);
    const modalContent= document.querySelector("#newsInfoDetail .modal-content");
    const result= await Shared.showInfo('news',newsId);
    if(!result) return;
    modalContent.innerHTML= result;
    newsInfoExists= true;
    bootstrap.Modal.getOrCreateInstance(this).show();
});
document.getElementById('deleteNews')?.addEventListener('show.bs.modal',async function(e){
    if(!e.relatedTarget?.dataset.newsid){ 
        e.preventDefault();
        return;
    }
    const newsId= e.relatedTarget.dataset.newsid;
    e.target.querySelector('button[data-action="deleteNews"]').dataset.newsid= newsId;
});
document.getElementById('addNews')?.addEventListener('hidden.bs.modal',function(e){
    const inputFields= e.target.querySelectorAll('input.wrong,textarea.wrong');
    inputFields.forEach(function(element){
        element.classList.remove('wrong');
        element.parentElement.querySelector('.prompt').textContent= '';
    });
});