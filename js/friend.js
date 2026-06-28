// 從後端friend/select.php拿所有friend的資料
async function loadFriend(){
    const result=await fetchData("../../friend/select.php")

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const friends=result.data

        const friend_list=document.querySelector(".friend-list")
        if(!friend_list) return
        
        if(friends.length===0){
            friend_list.innerHTML=`
                <div class="friend-item empty-state">
                    <p>No friends yet.</p>
                </div>
            `
            return
        }

        friend_list.innerHTML=friends.map(friendItemView).join("")

        return
    }

    handleResult(result)
}



// 一篇friend的版面結構
function friendItemView(friend){
    return`
        <div class='friend-item' data-friend-id='${friend.id}'>
            <img src="${friend.avatar}" alt="${friend.username}'s avatar">
            <h3>${friend.username}</h3>
            <p>${friend.bio}</p>
            <a href="../profile.php?user_id=${friend.id}">Profile</a>
            <a href="../message.php?user_id=${friend.id}">Message</a>
            <button type="button" class="friend-delete-btn">Delete Friend</button>
        </div>
    `
}



// 發friend id給 friend/delete.php 刪除
handleClick(".friend-delete-btn",async function(btn){
    const friend_item=btn.closest(".friend-item")
    if(!friend_item) return
    const friend_id=Number(friend_item.dataset.friendId)

    const confirmed=confirm("Are you sure you want to delete this friend?")
    if(!confirmed)return

    const data={
        friend_id:friend_id
    }

    const result=await sendData("../../friend/delete.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Friend deleted successfully!")
        loadFriend()
        return
    }

    handleResult(result)
})