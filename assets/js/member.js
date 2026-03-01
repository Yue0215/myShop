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
                    if(response.state===true){
                        window.location.href= "auth";
                    }else{
                        console.log('fail');
                    }
                } 
            }catch(e){}
                }
            });
    // Swal.fire({
    //     title: "Login Successful!",
    //     icon: "success",
    //     showConfirmButton: false,
    //     timer: 1500
    // }).then((result)=>{
    //     if (result.value) {}
    // });
    
}