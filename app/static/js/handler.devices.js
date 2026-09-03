// 获取列表容器
const chipContainer = document.getElementById('brands-container');
const phonesContainer = document.getElementById('phones-container');
const brandDeviceMap = new Map();

// 查找某个品牌的设备
function getDevicesByBrand(brand) {
    return brandDeviceMap.get(brand) || [];
}

// 添加新的品牌和设备
function addBrandAndDevice(brand, device) {
    if (!brandDeviceMap.has(brand)) {
        brandDeviceMap.set(brand, []);

        chip = document.createElement('mdui-chip');
        chip.className = 'brand-chip';
        chip.selectable = true;
        chip.selected = true;
        chip.textContent = brand;
        // 添加点击事件监听器
        chip.addEventListener('click', function (event) {
            toggleSelection(this);
        });

        chipContainer.appendChild(chip);

        deviceList = document.createElement('mdui-list');
        deviceList.className = 'devices-list';
        deviceList.id = brand + '-device-list';
        deviceList.style.display = 'inline';

        listHeader = document.createElement('mdui-list-header');
        listHeader.textContent = brand;
        deviceList.appendChild(listHeader)

        phonesContainer.appendChild(deviceList)
    }

    const devices = brandDeviceMap.get(brand);
    if (!devices.includes(device)) {
        devices.push(device);
        brandDeviceMap.set(brand, devices);

        const deviceItem = document.createElement('mdui-list-item');
        deviceItem.textContent = device.device_name;

        deviceList = document.getElementById(brand + '-device-list');
        deviceList.appendChild(deviceItem);
    }
}

/**
* 切换芯片的选中状态
* @param {HTMLElement} chip - 芯片元素
*/
function toggleSelection(chip) {
    console.log(chip.textContent)
    deviceList = document.getElementById(chip.textContent + '-device-list');
    // 切换设备列表的可见性
    toggleDisplay(deviceList);
}

/**
* 切换元素的可见性
* @param {HTMLElement} element - 要切换可见性的元素
*/
function toggleDisplay(element) {
    if (element.style.display == 'inline') {
        element.style.display = 'none';
    } else {
        element.style.display = 'inline';
    }
}

/**
* 选中指定的芯片
* @param {HTMLElement} chip - 芯片元素
*/
function selectChip(chip) {
    chip.classList.add('selected');
    console.log(`${chip.textContent} 已被选中`);
}