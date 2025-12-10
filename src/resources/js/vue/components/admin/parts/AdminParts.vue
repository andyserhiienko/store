<template>
    <fieldset
      v-for="(param, index) in params"
      :key="param.id"
      class="css-admin-parts-param-fieldset"
    >
      <legend class="css-admin-parts-param-legend">
        {{ getParamTitle(param) }}
      </legend>

      <div class="css-admin-parts-param-input-wrapper">
        <input type="checkbox" v-model="param.active" class="css-main-cursor-pointer" />
        <input
          type="text"
          v-model="param.name"
          placeholder="Название параметра"
          class="css-main-box-sizing css-admin-parts-param-input"
          maxlength="25"
        />
      </div>

      <select
        v-model="param.type"
        class="css-admin-parts-param-value-button css-admin-parts-vertical-skew"
      >
        <option value="text">Текст и любые значения</option>
        <option value="int">Только целые числа</option>
        <option value="float">Целые и дробные числа</option>
      </select>
    </fieldset>

    <button
      class="css-admin-parts-param-value-button css-admin-parts-vertical-skew css-admin-parts-param-add-new"
      @click="addParam"
    >
      Добавить новый параметр
    </button>
</template>

<script setup>
import { ref } from 'vue'

const params = ref([{ id: 1, active: false, name: '', type: 'text' }])

const addParam = () => {
  params.value.push({
    id: Date.now(),
    active: false,
    name: '',
    type: 'text',
  })
}

const getParamTitle = (param) => {
  if (param.name) {
    return param.name.length > 15
      ? `${param.name.slice(0, 15)}...${param.name.slice(-3)}`
      : param.name
  }
  return 'Параметр товара'
}
</script>
