const api = useApi();

export const getPractice = async () => {
  const res = await api("practices");
  return res;
};

export const getPracticeId = async (id: string) => {
  const res = await api(`practices/${id}`);
  return res;
};
