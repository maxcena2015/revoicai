// Omit empty params before send request
function omitEmptyParams(params) {
    const result = _.omitBy(params, (item) => !item)
    if (result.page == 1) {
        delete result.page
    }

    return result
}

// Insert array into array to position.
function insertArrayToArray(inArray, insertArray, pos) {
    let newArray = [... inArray]

    newArray.splice(pos, 0, ...insertArray)

    return newArray
}
// Converts a JavaScript data to a JSON string
function stringifyJSON(data = 'N/A', space = 2){
    return JSON.stringify(data, null, space)
}

function getCountBytes(value) {
    return new Blob([value]).size ?? 0
}

export {
    omitEmptyParams,
    insertArrayToArray,
    stringifyJSON,
    getCountBytes
}
