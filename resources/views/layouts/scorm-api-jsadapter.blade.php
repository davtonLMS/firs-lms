<script>
    var userId = "<?php echo Auth::id(); ?>";
    var courseId = "<?php echo $course_id; ?>";
    var moduleId = "<?php echo $module_id; ?>";
    var session = "<?php echo $session; ?>";
var storeName = 'scormData_' + userId
window.API.uri = "<?php echo $scormlog_url; ?>";


function API(){}
window.API     = API;
API.LMSInitialize     = LMSInitialize;
API.LMSFinish         = LMSFinish;
API.LMSGetValue       = LMSGetValue;
API.LMSSetValue       = LMSSetValue;
API.LMSCommit         = LMSCommit;
API.LMSGetLastError   = LMSGetLastError;
API.LMSGetErrorString = LMSGetErrorString;
API.LMSGetDiagnostic  = LMSGetDiagnostic;

// API.LM


// console.log(API)
function LMSInitialize() {
//...do your SCORM-compatible stuff
//     clearAll()
    setItem('Initialized', true);
}

function LMSGetValue(key) {
//...do your SCORM-compatible stuff

    // console.log("get key")
    console.log(key)


    if (!_isInitialized()) {
        _setError(301);
        return false;
    }

    let value = getItem(key);

    if (!value) {
        _setError(201);
        return "";
    }

    return value;

}

function LMSGetLastError() {
//...do your SCORM-compatible stuff
    let errors = getItem('errors');
    errors = JSON.parse(errors);
    if (errors && errors.length > 0) {
        return errors.pop();
    }
    return "";
}

function LMSGetErrorString(errorCode) {
    errorCode = errorCode.toString();
    let error = errorDefinition[errorCode];
    if (!error) return "";
    return error["errorString"];
}

function LMSGetDiagnostic(errorCode) {
    errorCode = errorCode.toString();
    let error = errorDefinition[errorCode];
    if (!error) return "";
    return error["diagnostic"];
}

function LMSSetValue(key, value) {
    // console.log("Set Key: " + key );
    // console.log("Set Key: " + key + " Value: " + value);
    // console.log('\n')
    if (!_isInitialized()) {
        _setError(301);
        return false;
    }
    setItem(key, value);
    return getItem(key);
}

function LMSFinish() {
//...do your SCORM-compatible stuff
    if (!_isInitialized()) {
        _setError(301);
        return false;
    }
    console.log('course is finished')
    let status = 'end'
    let _return = LMSCommit(status);
    setItem('Initialized', false);
    clearAll();
    return _return;
}

function LMSCommit(status = '') {
//...do your SCORM-compatible stuff

    let data = getAll();
    // let userId =
    delete data['errors'];
    delete data['Initialized'];
    data = JSON.stringify(data);

    console.log("moduleId: " + moduleId)

    let append = { data,
        userId: userId,
        courseId: courseId,
        moduleId: moduleId,
        session:session,
        status: status }

    console.log(data)
    // console.log(append)

    // data = Base64.encode(data);
    // let response;
    let _return = true;
    let apiURL = window.API.uri;

    // if (moduleId != null ){
    // if (moduleId != null ){
        $.post({
            url: apiURL,
            async: false,
            data: append,
            success: res => {
                response = res;
            },
            error: () => {
                _setError(101);
                _return = false;
            }
        });
    // }

    if (!response.success) {
      _setError(101);
      return false;
    }

    return _return;
}

function _isInitialized() {
    let initialized = getItem('Initialized');
    return initialized;
}

function  _setError(errorCode) {
    errorCode = errorCode.toString();
    let errors = getItem('errors');
    if (!errors) errors = '[]';
    errors = JSON.parse(errors);
    errors.push(errorCode);
    errors = JSON.stringify(errors);
    setItem('errors', errors);
}

function setItem(element, value) {
    let item = window.localStorage.getItem(storeName);
    if (!item) {
        window.localStorage.setItem(storeName, '{}');
    }
    item = window.localStorage.getItem(storeName);
    item = JSON.parse(item);
    item[element] = value;
    window.localStorage.setItem(storeName, JSON.stringify(item));
}

function getItem(element) {
    let item = window.localStorage.getItem(storeName);
    if (!item) {
        return null;
    }
    item = JSON.parse(item);
    let _return = item[element] || null;
    return _return;
}

function getAll() {

    let item = window.localStorage.getItem(storeName);
    if (!item) {
        return "";
    }
    item = JSON.parse(item);
    return item || "";
}

function clearAll() {
    window.localStorage.removeItem(storeName);
}

</script>
