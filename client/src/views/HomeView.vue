<script setup lang="ts">
const glideEffect = (e: MouseEvent) => {
    let div = e.currentTarget
    if (!(div instanceof HTMLElement)) return

    let style = getComputedStyle(div);
    let width = Math.round(e.clientX - Number(style.width.slice(0, -2))/2);
    let height = Math.round(e.clientY - 100 - Number(style.height.slice(0, -2))/2);
    
    div.style.cssText += `--coordinate-x: ${50 - width/100}%; --coordinate-y: ${50 - height/100}%`;
}
</script>

<template>
        <div class="home_wrapper">
                <div
                    class="main-img"
                    @mousemove="glideEffect"
                >
                    <div class="offer">
                        <h1>THIS'S MY FINAL OFFER!</h1>
                    </div>
                    <div class="menu-link">
                        <a href="/menu">PLEASE, BUY SMTH FROM US</a>
                    </div>
                </div>
                
                <div class="main-page-block">
                    <h2 class="headline">Our vision</h2>
                    <hr class="headline">

                    <ul class="thesis">
                        <li class="pic">
                            <img src="/src/assets/images/roasting.webp" alt="roasting" class="left" loading="lazy">
                        </li>
                        <li class="views">
                            <p>
                                We prepare our coffee from selected beans roasted using modern technology. The technology is so modern, and the beans are so selected that you have never seen a more roasted coffee in your life.
                            </p>
                            <p>
                                We advise you to drink it with cream and sugar, simply because it tastes even better!
                            </p>
                        </li>
                    </ul>
                    <ul class="thesis">
                        <li class="views">
                            <p>
                                We have strict quality control, we do not accept GMOs and do not cook for the future. Everything to make our guests happy.
                            </p>
                            <p>
                                We use only the freshest products. They literally just yesterday grew in the beds or ran across the field ... oh .. We did not tell you this.
                            </p>
                        </li>
                        <li class="pic">
                            <img src="/src/assets/images/freshness.webp" alt="coffee" class="right" loading="lazy">
                        </li>
                    </ul>
                    <ul class="thesis">
                        <li class="pic">
                            <img src="/src/assets/images/ecology.webp" alt="paper cup" class="left" loading="lazy">
                        </li>
                        <li class="views">
                            <p>
                                We only use recyclable materials because we care about the environment. We stand for responsible behavior towards nature.
                            </p>
                            <p>
                                And for this reason, we do not issue free packages, but not at all because it is an additional cost for us.
                            </p>
                        </li>
                    </ul>
                </div>

                <div class="parallax">
                    <div class="toner"></div>
                    <h2 class="headline">Varied menu</h2>
                    <hr class="headline">

                    <div class="text">
                        <p>
                            At your first request, we will bring you good coffee. And also pizza, rolls, burgers and everything you need for a great mood.
                        </p>
                    </div>

                    <ul>
                        <li>
                            <img src="/src/assets/images/icons/ring.webp" alt="ring" class="parallax-image" loading="lazy">
                        </li>
                        <li>
                            <img src="/src/assets/images/icons/upload.webp" alt="goods loading" class="parallax-image" loading="lazy">
                        </li>
                        <li>
                            <img src="/src/assets/images/icons/delivery.webp" alt="delivery" class="parallax-image" loading="lazy">
                        </li>
                        <li>
                            <img src="/src/assets/images/icons/transfer.webp" alt="transfer" class="parallax-image" loading="lazy">
                        </li>
                    </ul>
                </div>
                
                <div class="main-page-block">
                    <h2 class="headline">One more block</h2>
                    <hr class="headline">

                    <div class="one-more-class">
                        <div>
                            <h3>Now we have an Apple Juice!</h3>
                            <p>Find it in our menu and try to order</p>
                        </div>
                        <img src="/src/assets/images/juice.webp" alt="apple juice" loading="lazy">
                    </div>
                </div>
        </div>
</template>

<style scoped>
    .main-img {
        --coordinate-x: 50%;
        --coordinate-y: 50%;
        position: relative;
        width: 100%;
        height: calc(100vh - 85px);
        background-image: url(/src/assets/images/main-img.webp);
        background-repeat: no-repeat;
        background-position: var(--coordinate-x) var(--coordinate-y);
        background-size: 120%;
        transition: all 0.4s linear;
    }
    .offer {
        position: absolute;
        top: 0;
        left: 75px;
        display: flex;
        height: 100%;
        width: 300px;
        display: flex;
        align-items: center;
        color: white;
        font-size: 40px;
        font-weight: bold;
        user-select: none;
        cursor: default;
        line-height: 200%;
    }
    .menu-link {
        position: absolute;
        display: inline;
        width: 235px;
        bottom: 60px;
        right: 35px;
        padding: 10px;
        user-select: none;
        cursor: pointer;
        font-size: 30px;
        border-left: 2px solid white;
        overflow: hidden;
    }
    .menu-link a {
        position: relative;
        color: white;
    }
    .menu-link:before {
        content: "";
        position: absolute;
        top: 0;
        left: -100%;
        width: 200%;
        height: 100%;
        background: linear-gradient(to right, var(--vt-c-accent) 0%, var(--vt-c-accent) 50%, rgba(255, 255, 255, 0) 50%, rgba(255, 255, 255, 0) 100%);
        transition: all 0.7s var(--transition);
    }
    .menu-link:hover:before {
        left: 0;
    }
</style>