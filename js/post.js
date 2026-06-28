// 發送form的資料給post/insert.php
handleSubmit(".post-form",async function(form){
    const title=form.querySelector('[name="title"]').value.trim()
    const content=form.querySelector('[name="content"]').value.trim()
    const image=form.querySelector('[name="image"]').files[0]

    let base64=null
    if(image){
        base64=await imageToBase64(image)
    }

    const data={
        title:title,
        content:content,
        image:base64
    }

    const result=await sendData("../post/insert.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Post successful!")
        form.reset()
        loadPosts()
        return
    }

    handleResult(result)
})



// 從後端post/select.php拿所有post的資料
async function loadPosts(user_id=null){

    let url="../post/select.php"
    if(user_id){
        url=`../post/select.php?user_id=${user_id}`
    }

    const result=await fetchData(url)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const posts=result.data

        const post_list=document.querySelector(".post-list")
        if(!post_list) return

        if(posts.length===0){
            post_list.innerHTML=`
                <div class="post-item empty-state">
                    <p>No posts yet.</p>
                </div>
            `
            return
        }
        
        post_list.innerHTML=posts.map(postItemView).join("")
        posts.forEach(post=>{
            loadComment(post.id)    // post的DOM生成完了 就可以開始呼叫function
        })

        return
    }

    handleResult(result)
}



// 一篇post的結構
function postItemView(post){
    return `
        <div class="post-item" data-post-id="${post.id}">
            ${postView(post)}
            ${postEditView(post)}
            <div class="comment-list"></div>
            ${commentFormView(post)}
        </div>
    `
}



// post的主內容
function postView(post){
    return`
        <div class="post-view">
            <img src="${post.avatar}" alt="${post.username}'s avatar">
            <h3>${post.username}</h3>
            <strong>${post.title}</strong>
            <p>${post.content}</p>
            ${post.image?`<img src="${post.image}" alt="${post.username}'s image">`:""}
            <small>${post.created_at}</small>
            <p>Like count:${post.like_count}</p>
            <button type="button" class="like-btn">${post.is_liked?"Liked":"Like"}</button>
            ${current_user_id==post.user_id?`
                <button type="button" class="post-edit-view-btn">Edit</button>
                <button type="button" class="post-delete-view-btn">Delete</button>
            `:""}    
        </div>
    `
}



// edit post的主內容
function postEditView(post){
    return`
        <div class="post-edit">
            <form class="post-edit-form" data-post-id="${post.id}">
                <label>
                    Title :
                    <input type="text" name="title" value="${post.title}" required>
                </label>
                <label>
                    Content :
                    <textarea name="content" placeholder="Write something...">${post.content}</textarea>
                </label>
                <label>
                    ${post.image?`<img src="${post.image}" alt="${post.username}'s image">`:""}
                    Change Image :
                    <input type="file" name="new_image">
                </label>
                <button type="submit">Edit</button>
            </form>
            <button type="button" class="post-edit-cancel-btn">Cancel</button>
        </div>
    `
}



// postView 切換成 postEditView
handleClick(".post-edit-view-btn",function(btn){
    const post_item=btn.closest(".post-item")
    if(!post_item) return

    const post_edit=post_item.querySelector(".post-edit")
    const post_view=post_item.querySelector(".post-view")
    if(!post_edit || !post_view) return

    post_item.originalPostViewHtml=post_view.outerHTML
    post_edit.style.display="block"
    post_view.style.display="none"
})
// postEditView 切換成 postView
handleClick(".post-edit-cancel-btn",function(btn){
    const post_item=btn.closest(".post-item")
    if(!post_item) return

    const post_edit=post_item.querySelector(".post-edit")
    const post_view=post_item.querySelector(".post-view")
    if(!post_edit || !post_view) return

    // Restore the original view node so Cancel returns to the same grid DOM.
    if(post_item.originalPostViewHtml){
        post_view.outerHTML=post_item.originalPostViewHtml
    }else{
        post_view.style.display=""
    }
    post_edit.style.display=""
})



// 發postEditView 的資料給post/update.php
handleSubmit(".post-edit-form",async function(form){
    const post_id=Number(form.dataset.postId)
    const title=form.querySelector('[name="title"]').value.trim()
    const content=form.querySelector('[name="content"]').value.trim()
    const new_image=form.querySelector('[name="new_image"]').files[0]

    let base64=null;
    if(new_image){
        base64=await imageToBase64(new_image)
    }

    const data={
        post_id:post_id,
        title:title,
        content:content,
        new_image:base64
    }

    const result=await sendData("../post/update.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Post edited successfully!")
        form.reset()
        refreshPost(post_id)
        return
    }

    handleResult(result)
})



// 發post id給 post/delete.php 刪除
handleClick(".post-delete-view-btn",async function(btn){
    const post_item=btn.closest(".post-item")
    if(!post_item) return
    const post_id=Number(post_item.dataset.postId)

    const confirmed=confirm("Are you sure you want to delete this post?")
    if(!confirmed)return

    const data={
        post_id:post_id
    }

    const result=await sendData("../post/delete.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Post deleted successfully!")
        loadPosts()
        return
    }

    handleResult(result)
})



// 專門刷新單單一篇post的function
async function refreshPost(post_id){
    const result=await fetchData(`../post/select_by_id.php?post_id=${post_id}`)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const post=result.data
        const post_item=document.querySelector(`.post-item[data-post-id="${post.id}"]`)
        if(!post_item) return

        post_item.outerHTML=postItemView(post)      // 把原本的 postItemView() 整塊換掉
        loadComment(post_id)
        return
    }

    handleResult(result)
}



// search用的
// 專門刷新單單一篇post的function
async function refreshSearchPost(post_id){
    const result=await fetchData(`../post/select_by_id.php?post_id=${post_id}`)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const post=result.data
        const search_post_item=document.querySelector(`.search-post-item[data-search-post-id="${post_id}"]`)
        if(!search_post_item) return

        search_post_item.outerHTML=searchPostItemView(post)      // 把原本的 postItemView() 整塊換掉
        return
    }

    handleResult(result)
}
