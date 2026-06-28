// 處理全站層級的錯誤
window.handleGlobalError=function(result){
    // 伺服器出現錯誤
    if(result.status==="error" && result.message==="server_error"){
        alert("Server error. Please try again later.")
        return true   // 條件正確 執行並給外面知道
    }

    // session記錄的id和資料表不符
    if(result.status==="error" && result.message==="invalid_session"){
        window.location.href="../auth/logout.php?reason=invalid_session"
        return true
    }

    return false    // 沒有執行 並給外面知道
}



// 抓submit事件
window.handleSubmit=function(selector,callback){
    document.addEventListener("submit",function(event){
        const form=event.target.closest(selector)
        if(!form)return
        event.preventDefault()
        callback(form)
    })
}



// 抓click事件
window.handleClick=function(selector,callback){
    document.addEventListener("click",function(event){
        const element=event.target.closest(selector)
        if(!element)return
        event.preventDefault()
        callback(element)
    })
}



// 發送資料給後端
window.sendData=async function(url,data){
    try{
        const response=await fetch(url,{
            method:"POST",
            headers:{
                "Content-Type":"application/json"   // 「送出去」的資料格式
            },
            body:JSON.stringify(data)
        })

        // HTTP層錯誤（500/404等）
        if(!response.ok){
            return {
                status:"error",
                message:"server_error"
            }
        }

        const result=await response.json()
        return result

    }catch(error){
        console.log("Fetch error:",error)
        return {
            status:"error",
            message:"server_error"
        }
    }
}



// 向後端請求資料
window.fetchData=async function(url){
    try{
        const response=await fetch(url)

        // HTTP層錯誤（500/404等）
        if(!response.ok){
            return {
                status:"error",
                message:"server_error"
            }
        }

        const result=await response.json()
        return result

    }catch(error){
        console.log("Fetch error:",error)
        return {
            status:"error",
            message:"server_error"
        }
    }
}



// 用物件的方式來分辨result ( 但是通常不會放success的result )
const resultMessage={
    invalid_json:"Invalid request data.",

    email_empty:"Please enter your email.",
    username_empty:"Please enter a username.",
    password_empty:"Please enter a password.",
    confirm_password_empty:"Please confirm your password.",

    email_exists:"Email already exists!",
    username_exists:"Username already exists!",
    password_mismatch:"Passwords do not match.",
    account_not_found:"Account does not exist.",
    password_incorrect:"Incorrect password.",

    title_empty:"Title cannot be empty.",
    content_or_image_required:"At least one of content or image is required.",

    post_not_found:"This post does not exist.",
    comment_not_found:"This comment does not exist.",

    post_unauthorized:"You are not allowed to perform this action on this post.",
    comment_unauthorized:"You are not allowed to perform this action on this comment.",
    profile_unauthorized:"You are not allowed to perform this action on this profile.",

    cannot_friend_self:"You cannot add yourself as a friend.",
    not_friends:"You are not connected as friends.",

    friend_request_not_found:"This friend request does not exist.",
    friend_request_already_handled:"This friend request has already been processed.",

    friend_request_already_exists:"A friend request already exists between you two.",
    already_friends:"You are already friends.",
    friend_request_rejected:"This friend request was rejected.",

    cannot_message_yourself:"You cannot send a message to yourself.",
    message_unauthorized:"You are not allowed to delete this message.",

    type_and_keyword_required:"Type and keyword are required."
}

window.handleResult=function(result){
    // 會記錄在這裡通常都是error
    if(result.status!="error")return
    alert(resultMessage[result.message] || "Something went wrong. Please try again later.")
}



// 照片轉換成base64
window.imageToBase64=async function(image){
    return await new Promise((resolve,reject)=>{
        const reader=new FileReader()
        reader.onload=()=>resolve(reader.result)
        reader.onerror=()=>reject(reader.error)
        reader.readAsDataURL(image)
    })
}

