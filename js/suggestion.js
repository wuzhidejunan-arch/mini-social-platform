// 從後端friend/suggestion/select.php拿所有suggestion的資料
async function loadSuggestion(){
    const result=await fetchData("../../friend/suggestion/select.php")

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const suggestions=result.data

        const suggestion_list=document.querySelector(".suggestion-list")
        if(!suggestion_list) return
        
        if(suggestions.length===0){
            suggestion_list.innerHTML=`
                <div class="suggestion-item empty-state">
                    <p>No suggestions right now.</p>
                </div>
            `
            return
        }

        suggestion_list.innerHTML=suggestions.map(suggestionItemView).join("")

        return
    }

    handleResult(result)
}



// 一篇suggestion的版面結構
// 這裡的suggestion.id是指平台推薦的用戶
function suggestionItemView(suggestion){
    return`
        <div class='suggestion-item' data-suggested-user-id='${suggestion.id}'>
            <img src="${suggestion.avatar}" alt="${suggestion.username}'s avatar">
            <h3>${suggestion.username}</h3>
            <p>${suggestion.bio}</p>
            <a href="../profile.php?user_id=${suggestion.id}">Profile</a>
            <button type="button" class="send-request-btn">Add Friend</button>
        </div>
    `
}



// 發suggestion id給 friend/suggestion/insert.php 添加新的請求
handleClick(".send-request-btn",async function(btn){
    const suggestion_item=btn.closest(".suggestion-item")
    if(!suggestion_item) return
    const suggested_user_id=Number(suggestion_item.dataset.suggestedUserId)

    const data={
        suggested_user_id:suggested_user_id
    }

    const result=await sendData("../../friend/suggestion/insert.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Friend request sent!")
        loadSuggestion()
        return
    }

    handleResult(result)
})



// 這個是負責search的那一頁的
// 發suggestion id給 friend/suggestion/insert.php 添加新的請求
handleClick(".send-request-btn",async function(btn){
    const search_user_item=btn.closest(".search-user-item")
    if(!search_user_item) return
    const user_id=Number(search_user_item.dataset.searchUserId)

    const data={
        suggested_user_id:user_id
    }

    const result=await sendData("../friend/suggestion/insert.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert("Friend request sent!")
        return
    }

    handleResult(result)
})