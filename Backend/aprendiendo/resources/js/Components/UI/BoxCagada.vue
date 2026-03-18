<template>
    <div class="flex flex-col gap-6 h-full justify-start flex-1">
        <div class="card-base flex-1 flex flex-col justify-center min-h-64" style="height: 100%">
            <h3 class="title-section mb-4"> <slot name="headerCagada"></slot></h3>
            <slot/>            
        </div>
    </div>
</template>