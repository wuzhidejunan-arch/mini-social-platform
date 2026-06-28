// 發送form的資料轉換成string 放進網址裡
handleSubmit(".search-form",async function(form){
    const type=form.querySelector('[name="type"]').value.trim()
    const keyword=form.querySelector('[name="keyword"]').value.trim()

    const params=new URLSearchParams({
        type:type,
        keyword:keyword
    })

    location.href = `search.php?${params.toString()}`
})



// 要把使用者搜索的內容原封不動保留到search.php的那一頁
function fillSearchForm(){
    const params=new URLSearchParams(location.search)
    const type=(params.get("type") || "").trim()
    const keyword=(params.get("keyword") || "").trim()

    const search_form = document.querySelector(".search-form")
    if(!search_form) return

    const type_input=search_form.querySelector('[name="type"]')
    const type_keyword=search_form.querySelector('[name="keyword"]')

    if(type_input){
        type_input.value=type
    }

    if(type_keyword){
        type_keyword.value=keyword
    }
}



// 從後端拿資料
async function loadSearch(){
    const params=new URLSearchParams(location.search)
    const type=(params.get("type") || "").trim()
    const keyword=(params.get("keyword") || "").trim()

    const result=await fetchData(`../search/select.php?type=${encodeURIComponent(type)}&keyword=${encodeURIComponent(keyword)}`)
    if(handleGlobalError(result))return

    if(result.status=="success"){
        const searchs=result.data

        document.title=`Search:${keyword}`
        const search_title=document.querySelector(".search-title")
        
        if(search_title){
            search_title.textContent=`Search result for ${keyword}`
        }

        const search_section=document.querySelector(".search-section")
        if(!search_section) return

        if(searchs.length===0){
            search_section.innerHTML="<p>No found anything.</p>"
            return
        }

        if(type=="user"){
            search_section.innerHTML=searchs.map(searchUserItemView).join("")
            return
        }

        if(type=="post"){
            search_section.innerHTML=searchs.map(searchPostItemView).join("")
            return
        }

        return
    }

    handleResult(result)
}



// 過後要弄排版 post和user各自的
// 一篇user的結構
function searchUserItemView(searchs){
    return`
        <div class='search-user-item' data-search-user-id='${searchs.id}'>
            <img src="${searchs.avatar}" alt="${searchs.username}'s avatar">
            <h3>${searchs.username}</h3>
            <p>${searchs.bio}</p>
            <a href="profile.php?user_id=${searchs.id}">Profile</a>
            <button type="button" class="send-request-btn">Add Friend</button>
        </div>
    `
}



// 一篇post的結構
function searchPostItemView(searchs){
    return`
        <div class="search-post-item" data-search-post-id='${searchs.id}'>
            <img src="${searchs.avatar}" alt="${searchs.username}'s avatar">
            <h3>${searchs.username}</h3>
            <strong>${searchs.title}</strong>
            <p>${searchs.content}</p>
            ${searchs.image?`<img src="${searchs.image}" alt="${searchs.username}'s image">`:""}
            <small>${searchs.created_at}</small>
            <p>Like count:${searchs.like_count}</p>
            <button type="button" class="like-btn">${searchs.is_liked?"Liked":"Like"}</button>    
        </div>
    `
}