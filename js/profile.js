// 抓url裡的user_id
const params=new URLSearchParams(window.location.search)
const user_id=Number(params.get("user_id"))



// 從後端拿資料
async function loadProfile(user_id){
    const result=await fetchData(`../profile/select.php?user_id=${user_id}`)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const profile=result.data

        document.title=`${profile.username}'s Profile`
        const post_list_title=document.querySelector(".post-list-title")
        
        if(post_list_title){
            post_list_title.textContent=`${profile.username}'s Posts`
        }

        const profile_section=document.querySelector(".profile-section")
        if(!profile_section) return

        profile_section.innerHTML=""
        profile_section.innerHTML=profileItemView(profile)

        return
    }

    handleResult(result)
}
loadProfile(user_id)   // 呼叫function
loadPosts(user_id)  // 呼叫用戶的貼文



// 一篇post的結構
function profileItemView(profile){
    return`
        <div class="profile-item">
            ${profileView(profile)}
            ${profileEditView(profile)}
        </div>
    `
}



// profile的主內容
function profileView(profile){
    return`
        <div class="profile-view">
            <img src="${profile.avatar}" alt="${profile.username}'s avatar">
            <h3>${profile.username}</h3>
            <p>Gender: ${profile.gender}</p>
            <p>Birthday: ${profile.birthday??""}</p>
            <p>Location: ${profile.location}</p>
            <p>Bio: ${profile.bio}</p>

            ${current_user_id==profile.id?`
                <button type="button" class="profile-edit-view-btn">Edit Profile</button>
            `:""}    
        </div>
    `
}



// edit profile的主內容
function profileEditView(profile){
    return`
        <div class="profile-edit">
            <form class="profile-edit-form" data-user-id="${profile.id}">
                <label>
                    <img src="${profile.avatar}" alt="${profile.username}'s avatar">
                    Change Avatar :
                    <input type="file" name="new_avatar">
                </label>
                <label>
                    Username :
                    <input type="text" name="username" value="${profile.username}" required>
                </label>
                <label>
                    Gender :
                    <select name="gender">
                        <option value="hidden" ${profile.gender=='hidden'?'selected':''}>Hidden</option>
                        <option value="male" ${profile.gender=='male'?'selected':''}>Male</option>
                        <option value="female" ${profile.gender=='female'?'selected':''}>Female</option>
                    </select>
                </label>
                <label>
                    Birthday :
                    <input type="date" name="birthday" value="${profile.birthday??""}">
                </label>
                <label>
                    Location :
                    <input type="text" name="location" value="${profile.location??""}">
                </label>
                <label>
                    Bio :
                    <textarea name="bio" placeholder="Write something about you...">${profile.bio??""}</textarea>
                </label>
                <button type="submit">Edit</button> 
            </form> 
            <button type="button" class="profile-edit-cancel-btn">Cancel</button>
        </div>
    `
}



// profileView 切換成 profileEditView ( DOM還沒生成完 所以要用事件委託 )
handleClick(".profile-edit-view-btn",function(btn){
    const profile_view=btn.closest(".profile-view")
    const profile_edit=document.querySelector(".profile-edit")
    if(!profile_view || !profile_edit) return

    profile_edit.style.display="block"
    profile_view.style.display="none"
})
// profileEditView 切換成 profileView
handleClick(".profile-edit-cancel-btn",function(btn){
    const profile_edit=btn.closest(".profile-edit")
    const profile_view=document.querySelector(".profile-view")
    if(!profile_edit || !profile_view) return

    profile_view.style.display="block"
    profile_edit.style.display="none"
})



// 發profileEditView 的資料給profile/update.php
handleSubmit(".profile-edit-form",async function(form){
    const user_id=Number(form.dataset.userId)
    const new_avatar=form.querySelector('[name="new_avatar"]').files[0]
    const username=form.querySelector('[name="username"]').value.trim()
    const gender=form.querySelector('[name="gender"]').value.trim()
    const birthday=form.querySelector('[name="birthday"]').value.trim()
    const location=form.querySelector('[name="location"]').value.trim()
    const bio=form.querySelector('[name="bio"]').value.trim()

    let base64=null;
    if(new_avatar){
        base64=await imageToBase64(new_avatar)
    }

    const data={
        user_id:user_id,
        new_avatar:base64,
        username:username,
        gender:gender,
        birthday:birthday,
        location:location,
        bio:bio
    }

    const result=await sendData("../profile/update.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Profile edited successfully!")
        form.reset()
        loadProfile(user_id)
        return
    }

    handleResult(result)
})



// 因為profile可以從很多路勁進來
// 為了提升用戶體驗 back必須回到點開之前的那一頁
function profileBack(){
    const backBtn = document.querySelector(".profile-back-btn")

    if(backBtn){
        backBtn.addEventListener("click", function(){
            history.back()
        })
    }
}