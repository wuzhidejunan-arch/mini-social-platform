// 新增post的comment
function commentFormView(post){
    return`
        <div class="new-comment" data-post-id="${post.id}">
            <form class="comment-form" data-post-id="${post.id}">
                <label>
                    New Comment :
                    <textarea name="content" placeholder="Write something..."></textarea>
                </label>
                <label>
                    Image :
                    <input type="file" name="image">
                </label>
                <button type="submit">Comment</button>
            </form>
        </div>
    `
}



// 發送form的資料給comment/insert.php
handleSubmit(".comment-form",async function(form){
    const post_id=Number(form.dataset.postId)
    const content=form.querySelector('[name="content"]').value.trim()
    const image=form.querySelector('[name="image"]').files[0]

    if(!content && !image){
        alert("At least one of content or image is required.")
        return
    }
    
    let base64=null
    if(image){
        base64=await imageToBase64(image)
    }

    const data={
        post_id:post_id,
        content:content,
        image:base64
    }

    const result=await sendData("../comment/insert.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Comment successful!")
        form.reset()
        loadComment(post_id)
        return
    }

    handleResult(result)
})



// 從後端comment/select.php拿所有comment的資料
async function loadComment(post_id){
    const result=await fetchData(`../comment/select.php?post_id=${post_id}`)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const comments=result.data
        
        // 先抓comment_list 的div
        const comment_list=document.querySelector(`.post-item[data-post-id="${post_id}"] .comment-list`)
        if(!comment_list) return

        comment_list.innerHTML=comments.map(commentItemView).join("")

        return
    }

    handleResult(result)
}



// 一篇comment的結構( 會放進postItemView裡面 )
function commentItemView(comment){
    return `
        <div class="comment-item" data-comment-id="${comment.id}" data-post-id="${comment.post_id}">
            ${commentView(comment)}
            ${commentEditView(comment)}
        </div>
    `
}



// comment的主內容
function commentView(comment){
    return `
        <div class="comment-view">
            <img src="${comment.avatar}" alt="${comment.username}'s avatar">
            <h3>${comment.username}</h3>
            <p>${comment.content}</p>
            ${comment.image?`<img src="${comment.image}" alt="${comment.username}'s image">`:""}
            <small>${comment.created_at}</small>
            ${current_user_id==comment.user_id?`
                <button type="button" class="comment-edit-view-btn">Edit</button>
                <button type="button" class="comment-delete-view-btn">Delete</button>
            `:""}    
        </div>
    `
}



// edit comment的主內容
function commentEditView(comment){
    return`
        <div class="comment-edit">
            <form class="comment-edit-form" data-comment-id="${comment.id}" data-post-id="${comment.post_id}">
                <label>
                    Content :
                    <textarea name="content" placeholder="Write something...">${comment.content}</textarea>
                </label>
                <label>
                    ${comment.image?`<img src="${comment.image}" alt="${comment.username}'s image">`:""}
                    Change Image :
                    <input type="file" name="new_image">
                </label>
                <button type="submit">Edit</button>
            </form>
            <button type="button" class="comment-edit-cancel-btn">Cancel</button>
        </div>
    `
}



// commentView 切換成 commentEditView
handleClick(".comment-edit-view-btn",function(btn){
    const comment_item=btn.closest(".comment-item")
    if(!comment_item) return

    const comment_edit=comment_item.querySelector(".comment-edit")
    const comment_view=comment_item.querySelector(".comment-view")
    if(!comment_edit || !comment_view) return

    comment_edit.style.display="block"
    comment_view.style.display="none"
})
// commentEditView 切換成 commentView
handleClick(".comment-edit-cancel-btn",function(btn){
    const comment_item=btn.closest(".comment-item")
    if(!comment_item) return

    const comment_edit=comment_item.querySelector(".comment-edit")
    const comment_view=comment_item.querySelector(".comment-view")
    if(!comment_edit || !comment_view) return

    comment_view.style.display=""
    comment_edit.style.display=""
})



// 發commentEditView 的資料給comment/update.php
handleSubmit(".comment-edit-form",async function(form){
    const comment_id=Number(form.dataset.commentId)
    const post_id=Number(form.dataset.postId)
    const content=form.querySelector('[name="content"]').value.trim()
    const new_image=form.querySelector('[name="new_image"]').files[0]

    if(!content && !new_image){
        alert("At least one of content or image is required.")
        return
    }

    let base64=null;
    if(new_image){
        base64=await imageToBase64(new_image)
    }

    const data={
        comment_id:comment_id,
        content:content,
        new_image:base64
    }

    const result=await sendData("../comment/update.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Comment edited successfully!")
        form.reset()
        loadComment(post_id)
        return
    }

    handleResult(result)
})



// 發comment id給 comment/delete.php 刪除
handleClick(".comment-delete-view-btn",async function(btn){
    const comment_item=btn.closest(".comment-item")
    if(!comment_item) return
    const comment_id=Number(comment_item.dataset.commentId)
    const post_id=Number(comment_item.dataset.postId)

    const confirmed=confirm("Are you sure you want to delete this comment?")
    if(!confirmed)return

    const data={
        comment_id:comment_id
    }

    const result=await sendData("../comment/delete.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Comment deleted successfully!")
        loadComment(post_id)
        return
    }

    handleResult(result)
})
