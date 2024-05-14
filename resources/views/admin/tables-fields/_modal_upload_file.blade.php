<!-- Modal -->
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="UploadTableRecords" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

            <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Upload files</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="tableId" id="tableId" value="">
                Upload records for Table <span id="tableName"></span>
                <div class="mb-3">
                    <label for="formFile" class="form-label">Enter File to Upload</label>
                    <input class="form-control" type="file" id="fileToUpload" name="fileToUpload">
                  </div>
            </div>
            <div class="modal-footer" id="buttonsToProcess" >
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="processUpload()"  class="btn btn-danger">Confirm</button>
            </div>
            <div id="waitMessage" style="display: none" class="text-center">
                <div class="alert alert-warning" role="alert">
                    Uploading file, please wait... <img style="margin-left:20px;" src="{{url("/assets/images/spinner.gif")}}"  height="30px"/>
                </div>
            </div>
      </div>
    </div>
  </div>
<div>
