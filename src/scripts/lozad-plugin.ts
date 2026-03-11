import lozad from 'lozad';

//lozadJS观察器初始化逻辑
export function initLozad() {
    //将所有图片的src地址先处理为data-src
    const images = document.querySelectorAll('img:not(.ignore-lazy)') as NodeListOf<HTMLImageElement>;

    images.forEach(img => {

        if (!img.getAttribute('data-src') && img.src) {
            //复制原始src
            img.setAttribute('data-src', img.src);
            //清除原始src
            img.removeAttribute('src');
            //添加lozad类名
            img.classList.add('lozad');
        }
    });

    //lozad init
    const observer = lozad('.lozad', {
        rootMargin: '10px 0px',
        threshold: 0.1,
        loaded: function (el) {
            //淡入效果
            el.classList.add('loaded');
        }
    });

    observer.observe();

    //添加类型定义以防止window.lozadObserver的类型错误
    (window as any).lozadObserver = observer;

    return observer;
}