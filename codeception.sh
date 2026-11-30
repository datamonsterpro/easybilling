#!/usr/bin/env bash

source common.sh

codeception="./vendor/bin/codecept run "
tests_path="tests"
tests_dirs="api front"
errors=""


for tests_dir in ${tests_dirs}; do
  ok "Entering ${tests_dir}"
  tests=$(ls -I _bootstrap.php "${tests_path}/${tests_dir}/")
  for test in ${tests}; do
    folder="${tests_path}/${tests_dir}/${test}/"
    files=$(ls "${folder}")
    for file in ${files}; do
      testFile="${folder}${file}"
      echo -ne "Running ${testFile}"
      result=$(${codeception} "${testFile}" 2>&1)
      if [[ $? -ne 0 ]]; then
        fail " Failed"
        errors+="${result}"
      else
        ok " OK"
      fi
    done
  done
done

if [[ -z "${errors}" ]]; then
  ok "All tests passed"
  exit 0
else
  fail "Errors found"
  echo "${errors}"
  exit 1
fi
