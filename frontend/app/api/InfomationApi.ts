const api = useApi();

export const getInfomation = async () => {
  const res = await api("infomations");
  return res;
};

export const getInfomationId = async (id: string) => {
  const res = await api(`http://localhost:4001/infomations/${id}`);
  return res;
};
