<template>
  <el-tabs type="border-card">
    <el-tab-pane label="អ្នកប្រើប្រាស់">
      <SettingUser />
    </el-tab-pane>

    <el-tab-pane label="កំណត់ទូទៅ">
      <SettingWeb />
    </el-tab-pane>

    <el-tab-pane label="ព័ត៌មានស្ថាប័ន">
      <setting-foundation />
    </el-tab-pane>

    <el-tab-pane label="ទីតាំង & ទំនាក់ទំនង">
      <setting-contact />
    </el-tab-pane>

    <el-tab-pane label="ប្រព័ន្ធ">
      <setting-system />
    </el-tab-pane>
  </el-tabs>
</template>
