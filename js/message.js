// 抓url裡的user_id
const params=new URLSearchParams(window.location.search)
const user_id=Number(params.get("user_id"))



// 從後端message/select.php拿所有的資料
async function loadMessage(){
    const result=await fetchData(`../message/select.php?user_id=${user_id}`)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const recipient=result.recipient
        const messages=result.data

        document.title=`${recipient.username}'s Message`

        const recipient_name=document.querySelector(".recipient-name")
        const message_list=document.querySelector(".message-list")
        if(!message_list || !recipient_name) return
        
        recipient_name.innerText=`${recipient.username}` 

        if(messages.length===0){
            message_list.innerHTML="<p>Let's start talking now!</p>"
            return
        }

        message_list.innerHTML=messages.map(messageItemView).join("")

        return
    }

    handleResult(result)
}



// 一則message的版面結構
// 我join user但是不要select id 直接用message的sender id當做條件join user
function messageItemView(message){
    return`
        <div class="message-item ${Number(current_user_id) === Number(message.sender_id) ? 'my-message' : 'other-message'}" data-message-id="${message.id}">
            ${messageView(message)}
            ${messageEditView(message)}
        </div>
    `
}



function messageView(message){
    return`
        <div class="message-view">
            <img class="message-avatar" src="${message.avatar}" alt="">
            
            <div class="message-bubble">
                <h3>${message.username}</h3>
                <p>${message.content}</p>
                ${message.image?`<img src="${message.image}">`:""}
            </div>

            ${Number(current_user_id) === Number(message.sender_id)?`
                <div class="message-actions">
                    <button type="button" class="message-edit-view-btn">Edit</button>
                    <button type="button" class="message-delete-view-btn">Delete</button>
                </div>
            `:""}
        </div>
    `
}



// edit message的消息內容
function messageEditView(message){
    return`
        <div class="message-edit">
            <form class="message-edit-form" data-message-id="${message.id}">
                <textarea name="content" placeholder="Write something...">${message.content}</textarea>
                <label>
                    ${message.image?`<img src="${message.image}" alt="${message.username}'s image">`:""}
                    Change Image :
                    <input type="file" name="new_image">
                </label>
                <button type="submit">Edit</button>
            </form>
            <button type="button" class="message-edit-cancel-btn">Cancel</button>
        </div>
    `
}



// messageView 切換成 messageEditView
handleClick(".message-edit-view-btn",function(btn){
    const message_item=btn.closest(".message-item")
    if(!message_item) return

    const message_view=message_item.querySelector(".message-view")
    const message_edit=message_item.querySelector(".message-edit")
    if(!message_view || !message_edit) return

    message_edit.style.display="flex"   // 為了排版結構
    message_view.style.display="none"

    isEditingMessage=true
})
// messageEditView 切換成 messageView
handleClick(".message-edit-cancel-btn",function(btn){
    const message_item=btn.closest(".message-item")
    if(!message_item) return

    const message_view=message_item.querySelector(".message-view")
    const message_edit=message_item.querySelector(".message-edit")
    if(!message_view || !message_edit) return

    message_view.style.display=""    // 回到CSS原本設定
    message_edit.style.display="none"

    isEditingMessage=false
})



// 發messageEditView 的資料給message/update.php
handleSubmit(".message-edit-form",async function(form){
    const message_id=Number(form.dataset.messageId)
    const content=form.querySelector('[name="content"]').value.trim()
    const new_image=form.querySelector('[name="new_image"]').files[0]

    let base64=null;
    if(new_image){
        base64=await imageToBase64(new_image)
    }

    const data={
        message_id:message_id,
        content:content,
        new_image:base64
    }

    const result=await sendData("../message/update.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Message edited successfully!")
        form.reset()
        loadMessage()
        isEditingMessage=false
        return
    }

    handleResult(result)
})



// 發送form的資料給message/insert.php（在js寫id）
handleSubmit(".message-form",async function(form){
    const content=form.querySelector('[name="content"]').value.trim()
    const image=form.querySelector('[name="image"]').files[0]

    let base64=null
    if(image){
        base64=await imageToBase64(image)
    }

    const data={
        content:content,
        image:base64,
        user_id:user_id
    }

    const result=await sendData("../message/insert.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Sent successful!")
        form.reset()
        loadMessage()
        return
    }

    handleResult(result)
})



// 發message id給 message/delete.php 刪除
handleClick(".message-delete-view-btn",async function(btn){
    const message_item=btn.closest(".message-item")
    if(!message_item) return
    const message_id=Number(message_item.dataset.messageId)

    const confirmed=confirm("Are you sure you want to delete this message?")
    if(!confirmed)return

    const data={
        message_id:message_id
    }

    const result=await sendData("../message/delete.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Message deleted successfully!")
        loadMessage()
        return
    }

    handleResult(result)
})



// message正在edit時  先不要自動刷新
let messageInterval=null
let isEditingMessage=false

function initMessage(){
    loadMessage()

    messageInterval=setInterval(function(){
        if(isEditingMessage) return
        loadMessage()
    },5000)
}