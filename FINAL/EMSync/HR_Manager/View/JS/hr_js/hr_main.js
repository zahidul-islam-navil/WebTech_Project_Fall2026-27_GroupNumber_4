/* Notice Form Validation */

function validNoticeTitle() {
    let title = document.getElementById("noticeTitle").value.trim();
    document.getElementById("noticeTitleError").textContent = "";

    if (title === "") {
        document.getElementById("noticeTitleError").textContent =
            "Enter a notice title.";
        return false;
    }

    return true;
}

function validNoticeDescription() {
    let description = document.getElementById("noticeDescription").value.trim();
    document.getElementById("noticeDescriptionError").textContent = "";

    if (description === "") {
        document.getElementById("noticeDescriptionError").textContent =
            "Enter a notice description.";
        return false;
    }

    return true;
}

function validateNotice() {
    let title = validNoticeTitle();
    let description = validNoticeDescription();

    return title && description;
}