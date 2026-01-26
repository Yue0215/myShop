const titleAnimation= document.querySelector(".animation");
const searchBtn= document.getElementById("searchBtn");

//標題載入動畫
if(titleAnimation!=null){
    window.addEventListener("load",()=>{
        titleAnimation.classList.add("active");
    });
}
//點擊搜尋鍵時將導覽列收起
searchBtn.addEventListener("click",function(e){
    e.target.classList.add("collapsed");
    e.target.setAttribute("aria-expanded","false");
    document.getElementById("chooseList").classList.remove("show");
});
//點擊事件:商品收藏鍵
document.addEventListener("click",function(e){
    const target= e.target;
    if(target.closest("div").classList.contains("heart") || target.closest("button").classList.contains("cart")){
        e.preventDefault();
        e.stopPropagation();
    }
})
