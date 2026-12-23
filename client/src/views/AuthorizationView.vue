<script lang="ts" setup>


const submitForm = (event: Event) => {
    event.preventDefault();
    const form = event.target as HTMLFormElement;
    const formData = new FormData(form);
    const login = formData.get('login') as string;
    const password = formData.get('password') as string;

    // Perform your authorization logic here
    console.log('Login:', login);
    console.log('Password:', password);
};
</script>

<template>
    <div class="main">
        <div class="form-content">
            <h1 class="form-header">Authorization</h1>
            <form class="authorization-form" @submit="submitForm">
                <input type="email" maxlength="25" pattern="([a-z0-9]+)+@[a-z]+\.[a-z]{2,3}" required title="username@site.com" name="login" placeholder="email" class="form-input">
                <input type="password" name="password" required minlength="6" placeholder="password" class="form-input">
                <input type="submit" class="form-submit" value="Log in">
            </form>
            <a href="/recovery" class="password-recovery-link">Forgot your password?</a>
            <div class="flash"></div>
        </div>
    </div>
</template>

<style scoped></style>