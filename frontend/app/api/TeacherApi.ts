const api = useApi();

export const getTeacher = async () => {
  const res = await api("teacher");
  return res;
};

export const getTeacherById = async (id: string) => {
  const res = await api(`teacher/${id}`);
  return res;
};
