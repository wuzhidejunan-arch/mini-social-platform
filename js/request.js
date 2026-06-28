// 從後端friend/request/select.php拿所有request的資料
async function loadRequest(){
    const result=await fetchData("../../friend/request/select.php")

    if(handleGlobalError(result))return

    if(result.status=="success"){
        const requests=result.data

        const request_list=document.querySelector(".request-list")
        if(!request_list) return
        
        if(requests.length===0){
            request_list.innerHTML=`
                <div class="request-item empty-state">
                    <p>No friend requests.</p>
                </div>
            `
            return
        }

        request_list.innerHTML=requests.map(requestItemView).join("")

        return
    }

    handleResult(result)
}



// 一篇request的版面結構
// 這裡的request.id是指發送好友請求的用戶（己方是接收請求的）
function requestItemView(request){
    return`
        <div class='request-item' data-requester-id='${request.id}'>
            <img src="${request.avatar}" alt="${request.username}'s avatar">
            <h3>${request.username}</h3>
            <p>${request.bio}</p>
            <a href="../profile.php?user_id=${request.id}">Profile</a>
            <button type="button" class="request-accept-btn">Accept</button>
            <button type="button" class="request-reject-btn">Reject</button>
        </div>
    `
}



// 模版
// 發request id給 friend/request/update.php 更新(接受或拒絕)
async function updateRequestStatus(btn,status){
    const request_item=btn.closest(".request-item")
    if(!request_item) return
    const requester_id=Number(request_item.dataset.requesterId)

    const data={
        requester_id:requester_id,
        status:status
    }

    const result=await sendData("../../friend/request/update.php",data)

    if(handleGlobalError(result))return

    if(result.status=="success"){
        alert(status=="accepted"?"Friend request accepted.":"Friend request declined.")
        loadRequest()
        return
    }

    handleResult(result)
}



handleClick(".request-accept-btn",function(btn){
    updateRequestStatus(btn,"accepted")
})
handleClick(".request-reject-btn",function(btn){
    updateRequestStatus(btn,"rejected")
})