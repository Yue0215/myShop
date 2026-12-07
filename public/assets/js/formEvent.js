import * as SystemManagementNews from './system_management/news.js';

//輸入事件
document.addEventListener("input",function(e){
    const target= e.target;
    //輸入商品數量
    if(target.matches(".quantity")){
        if(document.body.id=="cart"){
            Cart.inputItemNum(target);
        }else{
            Product.inputItemNum(target);
        }
    }
});


//監聽搜尋商品表單提交
document.getElementById("productsSearchPop")?.addEventListener("submit",function(e){
    e.preventDefault();
    if(document.forms.productsSearchPop.search.value.trim()!==""){
        const param= encodeURIComponent((document.forms.productsSearchPop.search.value).replace(/[\/ ]/g,""));
        window.location.href= `/myShop/products?search=${param}`;
    }
});
document.getElementById("productsSearch")?.addEventListener("submit",function(e){
    e.preventDefault();
    if(document.forms.productsSearch.search.value.trim()!==""){
        const param= encodeURIComponent((document.forms.productsSearch.search.value).replace(/[\/ ]/g,""));
        window.location.href= `/myShop/products?search=${param}`;
    }
});

//系統管理照片上傳
document.getElementById('newsInfoDetail')?.addEventListener('change',function(e){
    this.querySelector('button[data-action="confirmEditNews"]').disabled= false;
    e.target.classList.add('border','border-warning');
    if(e.target.tagName!=='INPUT' || e.target.getAttribute('type')!=='file') return;
    const file= e.target.files[0];
    if(result.status===true){
        const img= e.target.closest('form').querySelector('img');
        if(img.getAttribute('src')) URL.revokeObjectURL(img.getAttribute('src'));
        img.setAttribute('src',result.url);
    }else{
        e.target.value= '';
        this.querySelector('.unitImg~.inputField .prompt').textContent= result.reason;
    }
});
document.getElementById('addNews')?.addEventListener('change',function(e){
    this.querySelector('button[data-action="addNews"]').disabled= false;
    if(e.target.tagName!=='INPUT' || e.target.getAttribute('type')!=='file') return;
    const file= e.target.files[0];
    const result= SystemManagementNews.showImg(file);
    console.log(result);
    if(result.status===true){
        const unitImg= e.target.closest('form').querySelector('.unitImg');
        unitImg.classList.remove('d-none');
        unitImg.querySelector('button[data-action="delImg"]').classList.remove('d-none');
        const img= unitImg.querySelector('img');
        if(img.getAttribute('src')) URL.revokeObjectURL(img.getAttribute('src'));
        img.setAttribute('src',result.url);
    }else{
        e.target.value= '';
        this.querySelector('.unitImg~.inputField .prompt').textContent= result.reason;
    }
});
//篩選必填
document.querySelector('.itemFilter')?.addEventListener('change',function(e){
    console.log('event!');
    const form= e.target.closest('form');
    const formData= new FormData(form);
    console.log([...formData.values()].filter(i=>i!==''));
    // const statusOptions= new FormData(form);
    // if(statusOptions.getAll('status[]').length===0){
    if([...formData.values()].filter(i=>i!=='').length===0){
    // console.log(form.querySelector('button[data-action^="filter"]'));
        form.querySelector('button[data-action^="filter"]').disabled= true;
    }else{
        form.querySelector('button[data-action^="filter"]').disabled= false;
    }
});