// 先抓兩個div
const signin_section=document.querySelector(".signin-section")
const register_section=document.querySelector(".register-section")
// 然後還有兩個btn
const signin_btn=document.querySelector(".signin-btn")
const register_btn=document.querySelector(".register-btn")



if(signin_section && register_section && signin_btn && register_btn){
    // 切換form
    register_btn.addEventListener("click",function(){
        register_section.style.display="block"
        signin_section.style.display="none"
    })
    signin_btn.addEventListener("click",function(){
        signin_section.style.display="block"
        register_section.style.display="none"
    })
}



// 發form的資料給register.php
handleSubmit(".register-form",async function(form){
    const email=form.querySelector('[name="email"]').value.trim()
    const username=form.querySelector('[name="username"]').value.trim()
    const password=form.querySelector('[name="password"]').value.trim()
    const confirm_password=form.querySelector('[name="confirm_password"]').value.trim()

    // 前端先檢查一次
    if(password!=confirm_password){
        alert("Passwords do not match.")
        return
    }

    const data={
        email:email,
        username:username,
        password:password,
        confirm_password:confirm_password
    }

    const result=await sendData("register.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Account created! You can sign in now.")
        form.reset()
        signin_section.style.display="block"
        register_section.style.display="none"
        return
    }

    handleResult(result)   // 不是success的話才跑這個
})



// 發form的資料給signin.php
handleSubmit(".signin-form",async function(form){
    const email=form.querySelector('[name="email"]').value.trim()
    const password=form.querySelector('[name="password"]').value.trim()

    const data={
        email:email,
        password:password
    }

    const result=await sendData("signin.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        form.reset()
        window.location.href="../page/homepage.php"
        return
    }

    handleResult(result)   // 不是success的話才跑這個
})



// 抓URL連接？後面的東西
const params=new URLSearchParams(window.location.search)
if(params.get("error")=="illegal_access"){
    alert("Please sign in before accessing that page.")
}
if(params.get("success")=="logout"){
    alert("You have been logged out.")
}
if(params.get("error")=="invalid_session"){
    alert("Your session has expired. Please log in again.")
}
