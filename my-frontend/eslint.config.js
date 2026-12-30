import js from '@eslint/js'
import globals from 'globals'
import pluginVue from 'eslint-plugin-vue'
import tseslint from 'typescript-eslint'

export default [
  { ignores: ['dist'] },
  js.configs.recommended,
  // .vue ファイルを読めるようにする
  ...pluginVue.configs['flat/essential'],
  {
    files: ['**/*.{js,ts,vue}'],
    languageOptions: {
      globals: globals.browser,
      // TypeScript を読めるようにする(教材に足した所)
      parserOptions: { parser: tseslint.parser },
    },
    rules: {
      'no-unused-vars': 'error', // 使っていない変数はエラー
      'no-console': 'warn', // console は警告
      eqeqeq: 'error', // == ではなく === を使う
    },
  },
  // .ts ファイルも TypeScript として読む(教材に足した所)
  { files: ['**/*.ts'], languageOptions: { parser: tseslint.parser } },
]
