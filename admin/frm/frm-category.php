<div class='frm frm-product' style="width:80%;">
    <div class='header'>
        <p></p>
        <div class='btn-close-frm'>
            <i class='fas fa-times'></i>
        </div>
    </div>
    <form class='upl'>
        <div class='body'>
        <input type="hidden" name="txt-edit-id" id="txt-edit-id" value="0">
        <div style="width:30%; float:left;">
            <label for="">ID</label>
            <input type="text" name="txt-id" id="txt-id" class='frm-control' readonly>
            <label for="">Name</label>
            <input type="text" name="txt-name" id="txt-name" class='frm-control'>
            <label for="">OD</label>
            <input type="text" name="txt-od" id="txt-od" class='frm-control'>
            <label for="">Lang(EN=English,KH=Khmer)</label>
            <select name="txt-lang" id="txt-lang" class="frm-control">
                <option value="EN">EN</option>
                <option value="KH">KH</option>
            </select>
            <label for="">Status(1=enble,2=disble)</label>
            <select name="txt-status" id="txt-status" class="frm-control">
                <option value="1">1</option>
                <option value="2">2</option>
            </select>
        </div>
        <div style="width:68%; margin-left:2%;float:left;">
            <label for="">Details</label>
            <textarea name="txt-detail" id="txt-detail" class='frm-control'></textarea> 
            <label for="">Photo</label>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
            <div class='img-box2'>
                <input type="file" name="txt-file" class="txt-file"  id="txt-file">
                <input type="text" class="txt-photo" name="txt-photo[]" id="txt-photo">
            </div>
        </div>
        </div>
        <div class='footer'>
            <div class='btn-post'>
                <i class='fas fa-save'></i> Save
            </div>
        </div>
    </form>
</div>