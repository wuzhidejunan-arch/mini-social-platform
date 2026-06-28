// 抓btn 傳post_id給like/like.php
handleClick(".like-btn",async function(btn){
    const post_item=btn.closest(".post-item")
    if(!post_item) return
    const post_id=Number(post_item.dataset.postId)

    const data={
        post_id:post_id
    }

    const result=await sendData("../like/like.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        refreshPost(post_id)
        return
    }

    handleResult(result)
})



// 這個是負責search的那一頁的
handleClick(".like-btn",async function(btn){
    const search_post_item=btn.closest(".search-post-item")
    if(!search_post_item) return
    const post_id=Number(search_post_item.dataset.searchPostId)

    const data={
        post_id:post_id
    }

    const result=await sendData("../like/like.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        refreshSearchPost(post_id)
        return
    }

    handleResult(result)
})